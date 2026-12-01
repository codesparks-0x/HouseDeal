<?php

namespace App\Services;

use App\Agent;
use Illuminate\Pagination\LengthAwarePaginator;

class AgentService extends BaseService
{
    /**
     * 经纪人列表（带筛选）
     */
    public function search(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Agent::query();

        if (!empty($filters['keyword'])) {
            $kw = $filters['keyword'];
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%")
                  ->orWhere('agency', 'like', "%{$kw}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * 经纪人详情
     */
    public function getDetail(int $id): Agent
    {
        return Agent::findOrFail($id);
    }

    /**
     * 创建经纪人
     */
    public function create(array $data): Agent
    {
        return Agent::create($this->filterNulls($data));
    }

    /**
     * 更新经纪人
     */
    public function update(int $id, array $data): Agent
    {
        $agent = Agent::findOrFail($id);
        $agent->update($this->filterNulls($data));
        return $agent;
    }

    /**
     * 删除经纪人
     */
    public function delete(int $id): bool
    {
        return Agent::findOrFail($id)->delete();
    }
}
