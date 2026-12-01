@extends('layouts.admin')

@section('title', '小区管理 - ' . config('site.name') . ' 后台')
@section('breadcrumb')<span class="divider">/</span> <a href="#">小区管理</a>@endsection

@section('content')
<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title">
            <span class="icon"><i class="icon-th"></i></span>
            <h5>小区列表</h5>
            <a href="{{ route('admin.communities.create') }}" class="btn btn-primary btn-mini pull-right" style="margin: 4px 10px;">添加小区</a>
        </div>
        <div class="widget-content nopadding">
            <form method="GET" class="form-inline" style="padding: 10px;">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="小区名称/城市/区域" class="input-large">
                <button type="submit" class="btn btn-primary btn-mini"><i class="icon-search"></i> 搜索</button>
            </form>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr><th>ID</th><th>小区名称</th><th>城市</th><th>区域</th><th>均价</th><th>建成年份</th><th>操作</th></tr>
                </thead>
                <tbody>
                    @foreach($communities as $community)
                    <tr>
                        <td>{{ $community->id }}</td>
                        <td>{{ $community->name }}</td>
                        <td>{{ $community->city }}</td>
                        <td>{{ $community->district }}</td>
                        <td>{{ $community->formatted_avg_price }}</td>
                        <td>{{ $community->build_year ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.communities.edit', $community->id) }}" class="btn btn-warning btn-mini"><i class="icon-edit"></i> 编辑</a>
                            <form action="{{ route('admin.communities.destroy', $community->id) }}" method="POST" style="display:inline" onsubmit="return confirm('确定删除？')">
                                {{ csrf_field() }} {{ method_field('DELETE') }}
                                <button class="btn btn-danger btn-mini"><i class="icon-trash"></i> 删除</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($communities->isEmpty())<tr><td colspan="7" style="text-align:center;color:#999;">暂无数据</td></tr>@endif
                </tbody>
            </table>
            <div style="padding: 10px;">{{ $communities->links() }}</div>
        </div>
    </div>
</div>
@endsection
