<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class InventoryScopeService
{
    /**
     * Get the currently selected shared inventory scope.
     */
    public function current(): array
    {
        return [
            'scope_brand' => session('inventory_scope.scope_brand'),
            'scope_product_id' => session('inventory_scope.scope_product_id'),
            'scope_device_type' => session('inventory_scope.scope_device_type'),
        ];
    }

    /**
     * Check whether any shared scope is active.
     */
    public function hasActiveScope(): bool
    {
        return collect($this->current())
            ->contains(fn ($value) => filled($value));
    }

    /**
     * Apply shared scope directly to a Product query.
     */
    public function applyToProducts(Builder $query): Builder
    {
        return $this->applyProductConditions($query);
    }

    /**
     * Apply shared scope to a Device query through its Product relation.
     */
    public function applyToDevices(Builder $query): Builder
    {
        $scope = $this->current();

        if (!$this->hasActiveScope()) {
            return $query;
        }

        return $query->whereHas('product', function (Builder $productQuery) use ($scope) {
            $this->applyProductConditions($productQuery, $scope);
        });
    }

    /**
     * Apply shared scope to an activity query through its Device relation.
     */
    public function applyToDeviceActivity(
        Builder $query,
        string $relation = 'device'
    ): Builder {
        $scope = $this->current();

        if (!$this->hasActiveScope()) {
            return $query;
        }

        return $query->whereHas(
            $relation . '.product',
            function (Builder $productQuery) use ($scope) {
                $this->applyProductConditions($productQuery, $scope);
            }
        );
    }

    /**
     * Apply Brand, Product and Device Type conditions.
     */
    private function applyProductConditions(
        Builder $query,
        ?array $scope = null
    ): Builder {
        $scope ??= $this->current();

        if (filled($scope['scope_brand'] ?? null)) {
            $query->where('brand', $scope['scope_brand']);
        }

        if (filled($scope['scope_product_id'] ?? null)) {
            $query->where('id', $scope['scope_product_id']);
        }

        if (filled($scope['scope_device_type'] ?? null)) {
            $query->where('type', $scope['scope_device_type']);
        }

        return $query;
    }
}