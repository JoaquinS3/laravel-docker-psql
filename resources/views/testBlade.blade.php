@extends('layouts.master')
@section('title', 'Uso de Plantillas')
@section('content')
    <h1>Uso de layouts Master</h1>
    <x-card>
        <x-slot:card_title>
            Datos Empleado
        </x-slot>
        <x-slot:card_subtitle>
            Jose Antonio Ortiz Corona
        </x-slot>
        <x-slot:card_text>
            Programador
        </x-slot>
    </x-card>

@endsection
