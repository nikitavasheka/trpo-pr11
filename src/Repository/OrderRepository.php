<?php
namespace App\Repository;
use RuntimeException;

class OrderRepository
{
    public function __construct(private string $file, private string $seed) {}
    public function read(): array
    {
        $path = is_file($this->file) ? $this->file : $this->seed;
        $raw = @file_get_contents($path);
        if ($raw === false) throw new RuntimeException('Не удалось прочитать заказы.');
        $orders = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($orders) || !array_is_list($orders)) throw new RuntimeException('Некорректное хранилище заказов.');
        return $orders;
    }
    public function save(array $order): array
    {
        $lock = @fopen($this->file . '.lock', 'c');
        if (!$lock) throw new RuntimeException('Не удалось открыть хранилище.');
        $temp = null;
        try {
            if (!flock($lock, LOCK_EX)) throw new RuntimeException('Не удалось заблокировать хранилище.');
            $orders = $this->read();
            $id = 0;
            foreach ($orders as $row) $id = max($id, (int)$row['id']);
            $order['id'] = $id + 1;
            $orders[] = $order;
            $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $temp = tempnam(dirname($this->file), 'order-');
            if ($temp === false || @file_put_contents($temp, $json) !== strlen($json) || !@rename($temp, $this->file)) throw new RuntimeException('Не удалось сохранить заказ.');
            return $order;
        } finally {
            if (is_string($temp) && is_file($temp)) unlink($temp);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
