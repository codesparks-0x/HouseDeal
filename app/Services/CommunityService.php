<?php

namespace App\Services;

use App\Community;
use Illuminate\Pagination\LengthAwarePaginator;

class CommunityService extends BaseService
{
    /**
     * 小区列表（带筛选）
     */
    public function search(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Community::query();

        if (!empty($filters['keyword'])) {
            $kw = $filters['keyword'];
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('city', 'like', "%{$kw}%")
                  ->orWhere('district', 'like', "%{$kw}%");
            });
        }
        if (!empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * 小区详情（含房源和设施）
     */
    public function getDetail(int $id): Community
    {
        return Community::with('houses', 'facilities')->findOrFail($id);
    }

    /**
     * 根据 ID 获取小区（编辑表单用，不加载关联）
     */
    public function getById(int $id): Community
    {
        return Community::findOrFail($id);
    }

    /**
     * 创建小区
     */
    public function create(array $data): Community
    {
        return Community::create($this->filterNulls($data));
    }

    /**
     * 更新小区
     */
    public function update(int $id, array $data): Community
    {
        $community = Community::findOrFail($id);
        $community->update($this->filterNulls($data));
        return $community;
    }

    /**
     * 删除小区
     */
    public function delete(int $id): bool
    {
        return Community::findOrFail($id)->delete();
    }
}
