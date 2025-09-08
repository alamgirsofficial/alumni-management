@extends('backend.layout.app')
@section('title', 'Event| List')




@section('content')

           @include('backend.component.events.event-list')
           @include('backend.component.events.event-delete')



@endsection