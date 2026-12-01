<?php

namespace App\Services;

use App\House;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class HouseService extends BaseService
{
    /**
     * 房源列表（带筛选 + 分页）
     *
     * @param array $filters  keyword / type / status / min_price / max_price
     * @param int   $perPage
     * @return LengthAwarePaginator
     */
    public function search(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = House::with('user', 'agent', 'community');

        $this->applyKeywordFilter($query, $filters['keyword'] ?? null);
        $this->applyTypeFilter($query, $filters['type'] ?? null);
        $this->applyStatusFilter($query, $filters['status'] ?? null);
        $this->applyPriceFilter($query, $filters['min_price'] ?? null, $filters['max_price'] ?? null);

        return $query->latest()->paginate($perPage);
    }

    /**
     * 精选房源
     */
    public function getFeatured(int $limit = 4): Collection
    {
        return House::featured()->latest()->limit($limit)->get();
    }

    /**
     * 最新房源
     */
    public function getLatest(int $limit = 8): Collection
    {
        return House::latest()->limit($limit)->get();
    }

    /**
     * 按 ID 查找房源（编辑表单用，不累计浏览量）
     */
    public function getById(int $id): House
    {
        return House::findOrFail($id);
    }

    /**
     * 房源详情（含关联 + 浏览量 +1）
     */
    public function getDetail(int $id): House
    {
        $house = House::with('user', 'agent', 'community', 'deals')->findOrFail($id);
        $house->incrementViewCount();
        return $house;
    }

    /**
     * 相关房源（同城）
     */
    public function getRelated(House $house, int $limit = 4): Collection
    {
        return House::where('city', $house->city)
            ->where('id', '!=', $house->id)
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * 创建房源
     */
    public function create(array $data, int $userId): House
    {
        $data['user_id'] = $userId;
        $data['images']  = $this->resolveImages($data['images'] ?? null);
        $data['status']  = $data['status'] ?? House::STATUS_SALE;
        return House::create($this->filterNulls($data));
    }

    /**
     * 更新房源（仅限管理员/内部使用，不做归属校验）
     */
    public function update(int $id, array $data): House
    {
        // 归属字段不允许通过更新请求修改，防止篡改房源归属
        unset($data['user_id']);
        $house = House::findOrFail($id);
        if (isset($data['images']) && is_string($data['images'])) {
            $data['images'] = $this->resolveImages($data['images']);
        }
        $house->update($this->filterNulls($data));
        return $house;
    }

    /**
     * 更新本人发布的房源（带归属校验，越权时抛 ModelNotFoundException → 404）
     */
    public function updateForUser(int $id, array $data, int $userId): House
    {
        House::where('user_id', $userId)->findOrFail($id);
        return $this->update($id, $data);
    }

    /**
     * 删除房源（软删除，仅限管理员/内部使用）
     */
    public function delete(int $id): bool
    {
        return House::findOrFail($id)->delete();
    }

    /**
     * 删除本人发布的房源（带归属校验，越权时抛 ModelNotFoundException → 404）
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $house = House::where('user_id', $userId)->findOrFail($id);
        return $house->delete();
    }

    // --- private helpers ---

    private function applyKeywordFilter(Builder $query, ?string $keyword): void
    {
        if (!$keyword) return;
        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%")
              ->orWhere('address', 'like', "%{$keyword}%")
              ->orWhere('city', 'like', "%{$keyword}%")
              ->orWhere('district', 'like', "%{$keyword}%");
        });
    }

    private function applyTypeFilter(Builder $query, ?string $type): void
    {
        if ($type) $query->where('type', $type);
    }

    private function applyStatusFilter(Builder $query, ?string $status): void
    {
        if ($status) $query->where('status', $status);
    }

    private function applyPriceFilter(Builder $query, ?string $min, ?string $max): void
    {
        if ($min) $query->where('price', '>=', $min);
        if ($max) $query->where('price', '<=', $max);
    }

    private function resolveImages($images): array
    {
        if (is_array($images)) return $images;
        if (is_string($images) && $images) return explode(',', $images);
        return ['/img/demo/gallery-boxed.jpg'];
    }
}
