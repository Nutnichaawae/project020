@extends('layouts.hp')

@section('title', isset($training) ? 'แก้ไขการอบรม' : 'สร้างการอบรม')
@section('m_trainings','active')

@push('head')
<style>
  .card{border-radius:16px}
</style>
@endpush

@section('content')
@php
  $isEdit = isset($training);
  $action = $isEdit
    ? route('hp.trainings.update', $training->id)
    : route('hp.trainings.store');
@endphp

<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">{{ $isEdit ? '✏️ แก้ไขการอบรม' : '📌 สร้างการอบรม' }}</h4>
  <a href="{{ route('hp.trainings.index') }}" class="btn btn-outline-secondary">⬅ กลับรายการ</a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <b>บันทึกไม่สำเร็จ</b>
    <ul class="mb-0">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ $action }}" method="POST" class="card border-0 shadow-sm">
  @csrf
  @if($isEdit) @method('PUT') @endif

  <div class="card-body row g-3">
    <div class="col-md-8">
      <label class="form-label fw-semibold">หัวข้อการอบรม <span class="text-danger">*</span></label>
      <input type="text" name="title" class="form-control"
             value="{{ old('title', $training->title ?? '') }}" required>
    </div>

    <div class="col-md-4">
      <label class="form-label fw-semibold">สถานะ</label>
      <select name="status" class="form-select">
        @php $status = old('status', $training->status ?? 'draft'); @endphp
        <option value="draft"     @selected($status==='draft')>ฉบับร่าง</option>
        <option value="scheduled" @selected($status==='scheduled')>กำหนดการแล้ว</option>
        <option value="done"      @selected($status==='done')>เสร็จสิ้น</option>
        <option value="canceled"  @selected($status==='canceled')>ยกเลิก</option>
      </select>
    </div>

    <div class="col-md-6">
      <label class="form-label fw-semibold">วันเวลาเริ่ม</label>
      <input type="datetime-local" name="start_datetime" class="form-control"
             value="{{ old('start_datetime', isset($training->start_datetime) ? \Carbon\Carbon::parse($training->start_datetime)->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="col-md-6">
      <label class="form-label fw-semibold">วันเวลาสิ้นสุด</label>
      <input type="datetime-local" name="end_datetime" class="form-control"
             value="{{ old('end_datetime', isset($training->end_datetime) ? \Carbon\Carbon::parse($training->end_datetime)->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="col-md-6">
      <label class="form-label fw-semibold">สถานที่</label>
      <input type="text" name="location" class="form-control"
             value="{{ old('location', $training->location ?? '') }}" placeholder="ห้องประชุม รพ.สต. ...">
    </div>

    <div class="col-md-3">
      <label class="form-label fw-semibold">จำนวนรับ (ถ้ามี)</label>
      <input type="number" name="capacity" class="form-control" min="0"
             value="{{ old('capacity', $training->capacity ?? '') }}">
    </div>

    <div class="col-12">
      <label class="form-label fw-semibold">รายละเอียด</label>
      <textarea name="detail" rows="4" class="form-control"
                placeholder="เนื้อหา จุดประสงค์ เอกสารที่ต้องเตรียม ฯลฯ">{{ old('detail', $training->detail ?? '') }}</textarea>
    </div>
  </div>

  <div class="card-footer d-flex gap-2">
    <button class="btn btn-success px-4" type="submit">บันทึก</button>
    <a href="{{ route('hp.trainings.index') }}" class="btn btn-outline-secondary">ยกเลิก</a>
  </div>
</form>
@endsection
