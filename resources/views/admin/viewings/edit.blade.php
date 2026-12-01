@extends('layouts.admin')
@section('title', '处理预约 - ' . config('site.name') . ' 后台')
@section('breadcrumb')<span class="divider">/</span> <a href="{{ route('admin.viewings.index') }}">看房预约</a> <span class="divider">/</span> 处理预约@endsection

@section('content')
<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title"><span class="icon"><i class="icon-calendar"></i></span><h5>预约详情 - #{{ $viewing->id }}</h5></div>
        <div class="widget-content nopadding">
            <table class="table table-bordered">
                <tr><th style="width:120px;">房源</th><td>{{ $viewing->house->title ?? '-' }}</td></tr>
                <tr><th>预约人</th><td>{{ $viewing->name }}</td></tr>
                <tr><th>联系电话</th><td>{{ $viewing->phone }}</td></tr>
                <tr><th>预约时间</th><td>{{ $viewing->appointment_time ? $viewing->appointment_time->format('Y-m-d H:i') : '-' }}</td></tr>
                <tr><th>备注</th><td>{{ $viewing->remark ?? '-' }}</td></tr>
                <tr><th>当前状态</th><td>{{ $viewing->status_label }}</td></tr>
            </table>
        </div>
    </div>
</div>

<div class="row-fluid" style="margin-top: 20px;">
    <div class="widget-box">
        <div class="widget-title"><span class="icon"><i class="icon-edit"></i></span><h5>更新预约状态</h5></div>
        <div class="widget-content nopadding">
            <form action="{{ route('admin.viewings.update', $viewing->id) }}" method="POST" class="form-horizontal">
                {{ csrf_field() }} {{ method_field('PUT') }}
                <div class="control-group">
                    <label class="control-label">预约状态</label>
                    <div class="controls">
                        <select name="status" class="span6">
                            <option value="pending" {{ $viewing->status == 'pending' ? 'selected' : '' }}>待确认</option>
                            <option value="confirmed" {{ $viewing->status == 'confirmed' ? 'selected' : '' }}>已确认</option>
                            <option value="completed" {{ $viewing->status == 'completed' ? 'selected' : '' }}>已完成</option>
                            <option value="canceled" {{ $viewing->status == 'canceled' ? 'selected' : '' }}>已取消</option>
                        </select>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="icon-ok"></i> 更新状态</button>
                    <a href="{{ route('admin.viewings.index') }}" class="btn">返回列表</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
