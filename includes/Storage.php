<?php

interface IFileIO
{
    public function save($data);
    public function load();
}

abstract class FileIO implements IFileIO
{
    protected $filepath;

    public function __construct($filename)
    {
        if (!file_exists($filename)) {
            if (false === @file_put_contents($filename, '')) {
                throw new Exception("Cannot create data source {$filename}.");
            }
        }
        if (!is_readable($filename) || !is_writable($filename)) {
            throw new Exception("Data source {$filename} is not readable or writable.");
        }
        $this->filepath = realpath($filename);
    }
}

class JsonIO extends FileIO
{
    private $assoc;

    public function __construct($filename, $assoc = true)
    {
        parent::__construct($filename);
        $this->assoc = $assoc;
    }

    public function load(): mixed
    {
        $file_content = file_get_contents($this->filepath);
        $data = json_decode($file_content, $this->assoc) ?: [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON decode error in {$this->filepath}: " . json_last_error_msg());
            return [];
        }
        return $data;
    }

    public function save($data): void
    {
        $json_content = json_encode($data, JSON_PRETTY_PRINT);
        if (file_put_contents($this->filepath, $json_content) === false) {
            throw new Exception("Failed to save data to {$this->filepath}");
        }
    }

    public function load_from_file(string $filename, bool $array_result = false, $default_data = []): mixed
    {
        if (!file_exists($filename)) {
            return $default_data;
        }
        $file_content = file_get_contents($filename);
        $result = json_decode($file_content, $array_result);
        return $result !== null ? $result : $default_data;
    }

    public function save_to_file(string $filename, $data): void
    {
        $json_content = json_encode($data, JSON_PRETTY_PRINT);
        file_put_contents($filename, $json_content);
    }
}

class SerializeIO extends FileIO
{
    public function load(): mixed
    {
        $file_content = file_get_contents($this->filepath);
        return unserialize($file_content) ?: [];
    }

    public function save($data): void
    {
        $serialized_content = serialize($data);
        file_put_contents($this->filepath, $serialized_content);
    }

    public function load_from_file(string $filename, bool $array_result = false, $default_data = []): mixed
    {
        if (!file_exists($filename)) {
            return $default_data;
        }
        $file_content = file_get_contents($filename);
        $result = unserialize($file_content);
        if ($array_result && is_object($result)) {
            $result = (array)$result;
        }
        return $result !== false && $result !== null ? $result : $default_data;
    }

    public function save_to_file(string $filename, $data): void
    {
        $serialized_content = serialize($data);
        file_put_contents($filename, $serialized_content);
    }
}

interface IStorage
{
    public function add($record): string;
    public function findById(string $id);
    public function findAll(array $params = []);
    public function findOne(array $params = []);
    public function update(string $id, $record);
    public function delete(string $id);
    public function findMany(callable $condition);
    public function updateMany(callable $condition, callable $updater);
    public function deleteMany(callable $condition);
}

class Storage implements IStorage
{
    protected $productsIO;
    protected $usersIO;
    protected $products;
    protected $users;

    public function __construct()
    {
        $this->productsIO = new JsonIO('storage/products.json', true);
        $this->usersIO = new JsonIO('storage/users.json', true);
        $this->products = (array)$this->productsIO->load();
        $this->users = (array)$this->usersIO->load();
    }

    public function __destruct()
    {
        try {
            $this->productsIO->save($this->products);
            $this->usersIO->save($this->users);
        } catch (Exception $e) {
            error_log("Failed to save data on destruction: " . $e->getMessage());
        }
    }

    // Product-related methods
    public function add($record): string
    {
        $id = uniqid('', true);
        $record['id'] = $id;
        $record['buyers'] = $record['buyers'] ?? [];
        $this->products[$id] = $record;
        return $id;
    }

    public function findById(string $id)
    {
        return $this->products[$id] ?? null;
    }

    public function findAll(array $params = []): array
    {
        return array_filter($this->products, function ($item) use ($params): bool {
            foreach ($params as $key => $value) {
                if (!isset($item[$key]) || $item[$key] !== $value) {
                    return false;
                }
            }
            return true;
        });
    }

    public function findOne(array $params = []): mixed
    {
        $found_items = $this->findAll($params);
        $first_index = array_key_first($found_items);
        return $first_index !== null ? $found_items[$first_index] : null;
    }

    public function update(string $id, $record): void
    {
        $record['id'] = $id;
        $record['buyers'] = $this->products[$id]['buyers'] ?? [];
        $this->products[$id] = $record;
    }

    public function delete(string $id): void
    {
        unset($this->products[$id]);
    }

    public function findMany(callable $condition): array
    {
        return array_filter($this->products, $condition);
    }

    public function updateMany(callable $condition, callable $updater): void
    {
        array_walk($this->products, function (&$item) use ($condition, $updater): void {
            if ($condition($item)) {
                $updater($item);
            }
        });
    }

    public function deleteMany(callable $condition): void
    {
        $this->products = array_filter($this->products, fn($item): bool => !$condition($item));
    }

    // User-related methods
    public function addUser($record): string
    {
        $id = uniqid('', true);
        $record['id'] = $id;
        $record['purchases'] = $record['purchases'] ?? [];
        $this->users[$id] = $record;
        return $id;
    }

    public function findUserById(string $id): mixed
    {
        return $this->users[$id] ?? null;
    }

    public function findUser(array $params = []): mixed
    {
        $found_users = array_filter($this->users, function ($user) use ($params): bool {
            foreach ($params as $key => $value) {
                if (!isset($user[$key]) || $user[$key] !== $value) {
                    return false;
                }
            }
            return true;
        });
        $first_index = array_key_first($found_users);
        return $first_index !== null ? $found_users[$first_index] : null;
    }

    public function updateUser(string $id, $record): void
    {
        $record['id'] = $id;
        $record['purchases'] = $this->users[$id]['purchases'] ?? [];
        $this->users[$id] = $record;
    }

    // Purchase-related method
    public function addPurchase(string $userId, string $productId, int $quantity): void
    {
        if (!isset($this->products[$productId]) || $this->products[$productId]['stock'] < $quantity) {
            throw new Exception("Invalid product ID or insufficient stock.");
        }

        // Update user purchases
        if (isset($this->users[$userId])) {
            $this->users[$userId]['purchases'][] = [
                'product' => $this->products[$productId]['name'],
                'quantity' => $quantity,
                'date' => date('Y-m-d')
            ];
        }

        // Update product stock and buyers
        $this->products[$productId]['stock'] -= $quantity;
        $this->products[$productId]['buyers'][] = [
            'username' => $this->users[$userId]['username'],
            'quantity' => $quantity,
            'date' => date('Y-m-d')
        ];
    }

    // Get all products (for homepage)
    public function getProducts(): array
    {
        return $this->products; // Preserve the associative array with IDs as keys
    }

    // Get all users (for admin purchase history, if needed)
    public function getUsers(): array
    {
        return array_values($this->users);
    }
}
?>