@extends('errors._base')

@section('title', 'Access denied')
@section('code', '403')
@section('heading', 'Access denied')
@section('message', $exception->getMessage() ?: 'You do not have permission to open this page.')