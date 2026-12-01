@extends('layouts.admin')

@section('title', '添加小区 - ' . config('site.name') . ' 后台')
@section('breadcrumb')<span class="divider">/</span> <a href="{{ route('admin.communities.index') }}">小区管理</a> <span class="divider">/</span> 添加小区@endsection

@section('content')
<div class="row-fluid">
    <div class="widget-box">
        <div class="widget-title"><span class="icon"><i class="icon-plus"></i></span><h5>添加小区</h5></div>
        <div class="widget-content">
            <form action="{{ route('admin.communities.store') }}" method="POST" class="form-horizontal">
                {{ csrf_field() }}
                <div class="control-group"><label class="control-label">名称 *</label><div class="controls"><input type="text" name="name" required class="input-xxlarge"></div></div>
                <div class="control-group"><label class="control-label">城市</label><div class="controls"><input type="text" name="city" class="input-large"></div></div>
                <div class="control-group"><label class="control-label">区域</label><div class="controls"><input type="text" name="district" class="input-large"></div></div>
                <div class="control-group"><label class="control-label">地址</label><div class="controls"><input type="text" name="address" class="input-xxlarge"></div></div>
                <div class="control-group"><label class="control-label">建成年份</label><div class="controls"><input type="number" name="build_year" class="input-small"></div></div>
                <div class="control-group"><label class="control-label">开发商</label><div class="controls"><input type="text" name="developer" class="input-large"></div></div>
                <div class="control-group"><label class="control-label">物业公司</label><div class="controls"><input type="text" name="property_company" class="input-large"></div></div>
                <div class="control-group"><label class="control-label">绿化率(%)</label><div class="controls"><input type="number" step="0.1" name="green_rate" class="input-small"></div></div>
                <div class="control-group"><label class="control-label">均价(元/㎡)</label><div class="controls"><input type="number" name="avg_price" class="input-medium"></div></div>
                <div class="control-group"><label class="control-label">描述</label><div class="controls"><textarea name="description" rows="3" class="input-xxlarge"></textarea></div></div>
                <div class="control-group"><div class="controls"><button type="submit" class="btn btn-primary"><i class="icon-save"></i> 保存</button> <a href="{{ route('admin.communities.index') }}" class="btn">返回</a></div></div>
            </form>
        </div>
    </div>
</div>
@endsection
