<?php

namespace App\Models;

class Cart
{
	public $items = null;
	public $totalQty = 0;
	public $totalPrice = 0;

	public function __construct($oldCart)
	{
		if ($oldCart) {
			$this->items = $oldCart->items;
			$this->totalQty = $oldCart->totalQty;
			$this->totalPrice = $oldCart->totalPrice;
		}
	}

	private function getBasePrice($item, $size)
	{
		$base_price = $item->promotion_price == 0 ? $item->unit_price : $item->promotion_price;
		if ($size == 'S') {
			return max(0, $base_price - 30000);
		} elseif ($size == 'L') {
			return $base_price + 30000;
		}
		return $base_price;
	}

	public function add($item, $id, $size = 'M')
	{
        $key = $id . '_' . $size;
        $base_price = $this->getBasePrice($item, $size);
		$mathang = ['qty' => 0, 'price' => $base_price, 'item' => $item, 'size' => $size];
		if ($this->items) {
			if (array_key_exists($key, $this->items)) {
				$mathang = $this->items[$key];
			}
		}
		$mathang['qty']++;
		$mathang['price'] = $base_price * $mathang['qty'];
		$this->items[$key] = $mathang;
		$this->totalQty++;
		$this->totalPrice += $base_price;
	}

	public function addMany($item, $id, $soluong, $size = 'M')
	{
        $key = $id . '_' . $size;
        $base_price = $this->getBasePrice($item, $size);
		$mathang = ['qty' => 0, 'price' => $base_price, 'item' => $item, 'size' => $size];
		if ($this->items) {
			if (array_key_exists($key, $this->items)) {
				$mathang = $this->items[$key];
			}
		}
		$mathang['qty'] = $mathang['qty'] + $soluong;
		$mathang['price'] = $base_price * $mathang['qty'];
		$this->items[$key] = $mathang;
		$this->totalQty += $soluong;
		$this->totalPrice += $base_price * $soluong;
	}

	public function reduceByOne($key)
	{
		$this->items[$key]['qty']--;
        $item = $this->items[$key]['item'];
        $size = $this->items[$key]['size'] ?? 'M';
        $unit_price = $this->getBasePrice($item, $size);
		$this->items[$key]['price'] -= $unit_price;
		$this->totalQty--;
		$this->totalPrice -= $unit_price;
		if ($this->items[$key]['qty'] <= 0) {
			unset($this->items[$key]);
		}
	}

	public function removeItem($key)
	{
		$this->totalQty -= $this->items[$key]['qty'];
		$this->totalPrice -= $this->items[$key]['price'];
		unset($this->items[$key]);
	}

	public function updateItem($key, $qty)
	{
		$this->totalQty -= $this->items[$key]['qty'];
		$this->totalPrice -= $this->items[$key]['price'];

		$this->items[$key]['qty'] = $qty;
		$item = $this->items[$key]['item'];
        $size = $this->items[$key]['size'] ?? 'M';
        $unit_price = $this->getBasePrice($item, $size);
		$this->items[$key]['price'] = $unit_price * $qty;

		$this->totalQty += $this->items[$key]['qty'];
		$this->totalPrice += $this->items[$key]['price'];

		if ($this->items[$key]['qty'] <= 0) {
			unset($this->items[$key]);
		}
	}
}
