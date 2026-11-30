@extends('layouts.app')

@section('title', $document->title ?? 'عرض الوثيقة')

@section('content')
    @include('partials.document_header')
    @include('partials.document_preview')
    @include('partials.attachments')
    @include('partials.replies_view_only')
@endsection
