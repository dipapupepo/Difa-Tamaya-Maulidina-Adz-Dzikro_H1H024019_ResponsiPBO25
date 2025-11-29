<?php
class RiwayatLatihan {

    private array $data = []; // properti utama, aman di PHP 8.2+

    public function add($item) {
        $item["waktu"] = date("d/m/Y H:i");
        $this->data[] = $item;
    }

    public function all() {
        return $this->data;
    }
}
