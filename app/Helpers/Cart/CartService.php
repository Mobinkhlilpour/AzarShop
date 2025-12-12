<?php

namespace App\Helpers\Cart;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartService
{
    protected $cart;
    protected $name = 'cart';

    public function __construct()
    {
        $this->cart = collect(json_decode(request()->cookie($this->name), true) ?: []);
    }

    public function count()
    {
        return $this->cart->count();
    }

    /**
     * Check existence.
     * If $key is a Model -> returns true if any item with that subject exists (regardless of color/size).
     * If $key is an item id -> checks by id.
     */
    public function has($key)
    {
        if ($key instanceof Model) {
            return $this->cart->contains(function ($item) use ($key) {
                return isset($item['subject_id'], $item['subject_type']) &&
                    $item['subject_id'] == $key->id &&
                    $item['subject_type'] === get_class($key);
            });
        }

        return $this->cart->has($key) || $this->cart->firstWhere('id', $key) !== null;
    }

    /**
     * Put item into cart.
     *
     * $value must be an array containing at least 'quantity' and optionally 'color_id' and 'size_id'.
     * If $obj (Model) is provided, subject_id/subject_type will be set automatically.
     *
     * Behavior:
     * - If existing item with same (subject_id + subject_type + color_id + size_id) -> increment quantity.
     * - Else create new item with a random 'id'.
     */
    public function put($value, $obj = null)
    {
        // normalize incoming $value to array
        $value = is_array($value) ? $value : (array) $value;

        // attach subject if Model provided
        if (!is_null($obj) && $obj instanceof Model) {
            $value = array_merge($value, [
                'subject_id' => $obj->id,
                'subject_type' => get_class($obj),
            ]);
        }

        // ensure quantity exists
        if (!isset($value['quantity']) || !is_numeric($value['quantity'])) {
            $value['quantity'] = 1;
        } else {
            $value['quantity'] = (int) $value['quantity'];
        }

        // ensure color_id and size_id keys exist (can be null)
        $value['color_id'] = $value['color_id'] ?? null;
        $value['size_id'] = $value['size_id'] ?? null;

        // Try to find matching item by subject + color + size
        $existingKey = $this->findMatchingKey($value);

        if ($existingKey !== null) {
            // merge quantity into existing item
            $existing = collect($this->cart->get($existingKey));
            $newQuantity = ($existing['quantity'] ?? 0) + $value['quantity'];
            $existing = $existing->merge(['quantity' => $newQuantity])->toArray();

            // keep the same id (existingKey)
            $existing['id'] = $existingKey;
            $this->cart->put($existingKey, $existing);
        } else {
            // new item: ensure id
            $value['id'] = $value['id'] ?? Str::random(10);

            // store
            $this->cart->put($value['id'], $value);
        }

        Cookie::queue($this->name, $this->cart->toJson(), 60 * 24 * 7);

        return $this;
    }

    /**
     * Update an item.
     * $key can be:
     *  - item id (string)
     *  - Model -> will target first item with that subject (if multiple colors exist, it picks the first)
     *
     * $options can be numeric (delta to quantity) or array of attributes to merge.
     */
    public function update($key, $options)
    {
        $item = $this->get($key, false);

        if (!$item) {
            return;
        }

        $item = collect($item);

        if (is_numeric($options)) {
            $item = $item->merge([
                'quantity' => max(0, ($item['quantity'] ?? 0) + (int) $options)
            ]);
        } elseif (is_array($options) || $options instanceof \ArrayAccess) {
            $item = $item->merge((array) $options);
        }

        // If the id changed? we keep the same id
        $id = $item['id'] ?? null;
        if (!$id) {
            // fallback (shouldn't normally happen)
            $id = Str::random(10);
            $item['id'] = $id;
        }

        $this->cart->put($id, $item->toArray());
        Cookie::queue($this->name, $this->cart->toJson(), 60 * 24 * 7);
    }

    /**
     * Delete item.
     * $key can be:
     *  - item id -> deletes that item
     *  - Model -> deletes all items that match subject (regardless of color/size)
     */
    public function delete($key)
    {
        if ($key instanceof Model) {
            $this->cart = $this->cart->filter(function ($item) use ($key) {
                // keep item if NOT (subject_id == key->id AND subject_type == class)
                if (!isset($item['subject_id'], $item['subject_type'])) {
                    return true;
                }
                return ! ($item['subject_id'] == $key->id && $item['subject_type'] === get_class($key));
            })->values()->keyBy(function ($item) {
                return $item['id'] ?? Str::random(8);
            });
        } else {
            // assume $key is item id
            if ($this->cart->has($key)) {
                $this->cart->forget($key);
            } else {
                // try to remove by matching 'id' field in values (compat)
                $this->cart = $this->cart->filter(function ($item) use ($key) {
                    return ($item['id'] ?? null) != $key;
                })->values()->keyBy(function ($item) {
                    return $item['id'] ?? Str::random(8);
                });
            }
        }

        Cookie::queue($this->name, $this->cart->toJson(), 60 * 24 * 7);

        return true;
    }

    /**
     * Get item
     * $key can be item id or Model.
     * If Model -> returns first item matching that subject (regardless of color/size).
     */
    public function get($key, $withRelationship = true)
    {
        $item = null;

        if ($key instanceof Model) {
            $item = $this->cart->first(function ($i) use ($key) {
                return isset($i['subject_id'], $i['subject_type']) &&
                    $i['subject_id'] == $key->id &&
                    $i['subject_type'] === get_class($key);
            });
        } else {
            // by id
            if ($this->cart->has($key)) {
                $item = $this->cart->get($key);
            } else {
                $item = $this->cart->firstWhere('id', $key);
            }
        }

        if (!$item) {
            return null;
        }

        return $withRelationship ? $this->withRelationshipIfExist($item) : $item;
    }

    public function all()
    {
        $cart = $this->cart->map(function ($item) {
            return $this->withRelationshipIfExist($item);
        });

        return $cart;
    }

    protected function withRelationshipIfExist($item)
    {
        if (isset($item['subject_id']) && isset($item['subject_type'])){
            $class = $item['subject_type'];
            $subject = (new $class())->find($item['subject_id']);

            $item[strtolower(class_basename($class))] = $subject;

            // رنگ و سایز
            if(isset($item['color_id']) && $item['color_id']){
                $item['color'] = \App\Models\Color::find($item['color_id']);
            }

            if(isset($item['size_id']) && $item['size_id']){
                $item['size'] = \App\Models\Size::find($item['size_id']);
            }

            // پاک کردن subject_id/type
            unset($item['subject_id']);
            unset($item['subject_type']);

            return $item;
        }

        return $item;
    }


    /**
     * Switch instance (cookie name)
     */
    public function instance(string $name)
    {
        $this->name = $name;
        $this->cart = collect(json_decode(request()->cookie($name), true) ?: []);
        return $this;
    }

    public function flush()
    {
        $this->cart = collect([]);
        Cookie::queue($this->name, $this->cart->toJson(), 60 * 24 * 7);
        return $this;
    }

    /**
     * Find existing cart key that matches by subject_id + subject_type + color_id + size_id.
     * Returns the item key (id) or null.
     */
    protected function findMatchingKey(array $attrs)
    {
        // only attempt matching if subject info exists
        if (!isset($attrs['subject_id'], $attrs['subject_type'])) {
            return null;
        }

        foreach ($this->cart as $key => $item) {
            $itemColor = $item['color_id'] ?? null;
            $itemSize = $item['size_id'] ?? null;

            if (
                isset($item['subject_id'], $item['subject_type']) &&
                $item['subject_id'] == $attrs['subject_id'] &&
                $item['subject_type'] === $attrs['subject_type'] &&
                ($itemColor === ($attrs['color_id'] ?? null)) &&
                ($itemSize === ($attrs['size_id'] ?? null))
            ) {
                return $key;
            }
        }

        return null;
    }


    public function findDuplicate($productId, $colorId = null, $sizeId = null)
    {
        return $this->cart
            ->filter(function ($item) use ($productId, $colorId, $sizeId) {

                return
                    isset($item['product_id']) &&
                    $item['product_id'] == $productId &&
                    ($item['color_id'] ?? null) == $colorId &&
                    ($item['size_id'] ?? null) == $sizeId;
            })
            ->keys()
            ->first(); // id آیتم را برمی‌گرداند
    }

}
