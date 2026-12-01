@extends('layouts.admin')
@section('title', '看房预约管理 - ' . config('site.name') . ' 后台')
@section('breadcrumb')<span class="divider">/</span> <a href="#">看房预约</a>@endsection

@section('content')
<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title"><span class="icon"><i class="icon-calendar"></i></span><h5>预约列表</h5></div>
        <div class="widget-content nopadding">
            <form action="{{ route('admin.viewings.index') }}" method="GET" class="form-inline" style="padding: 10px;">
                <select name="status" class="form-control" style="width: 120px;">
                    <option value="">全部状态</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>待确认</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>已确认</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>已完成</option>
                    <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>已取消</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="icon-filter"></i> 筛选</button>
            </form>
            <table class="table table-bordered table-striped">
                <thead><tr><th>ID</th><th>房源</th><th>预约人</th><th>联系电话</th><th>预约时间</th><th>状态</th><th>操作</th></tr></thead>
                <tbody>
                    @foreach($viewings as $viewing)
                    <tr>
                        <td>{{ $viewing->id }}</td>
                        <td>{{ $viewing->house->title ?? '-' }}</td>
                        <td>{{ $viewing->name }}</td>
                        <td>{{ $viewing->phone }}</td>
                        <td>{{ $viewing->appointment_time ? $viewing->appointment_time->format('Y-m-d H:i') : '-' }}</td>
                        <td>{{ $viewing->status_label }}</td>
                        <td>
                            <a href="{{ route('admin.viewings.edit', $viewing->id) }}" class="btn btn-warning btn-mini"><i class="icon-pencil"></i> 处理</a>
                            <form action="{{ route('admin.viewings.destroy', $viewing->id) }}" method="POST" style="display:inline;" onclick="return confirm('确定删除该预约记录吗？');">
                                {{ csrf_field() }} {{ method_field('DELETE') }}
                                <button type="submit" class="btn btn-danger btn-mini"><i class="icon-remove"></i> 删除</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($viewings->isEmpty())<tr><td colspan="7" class="text-center text-muted" style="padding: 20px;">暂无预约记录</td></tr>@endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="text-center">{{ $viewings->links() }}</div>
@endsection
