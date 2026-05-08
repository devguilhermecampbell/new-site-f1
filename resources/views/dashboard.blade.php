@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; gap: 20px; margin-top: 50px;">
        <div style="width: 150px; height: 150px; border: 4px solid #e10600; border-radius: 15px; background: #222; overflow: hidden;">
            <img src="https://via.placeholder.com/150" alt="Piloto" style="width: 100%; height: 100%; object-fit: cover;">
        </div>

        <div>
            <h1 style="margin: 0; border-left: none; padding-left: 0;">PILOTO: {{ Auth::user()->name ?? 'Visitante' }}</h1>
            <p style="font-size: 1.5rem; color: #e10600; font-weight: bold; font-style: italic;">LEVEL: 1</p>
            
            <div style="width: 300px; height: 20px; background: #333; border-radius: 10px; margin-top: 10px;">
                <div style="width: 10%; height: 100%; background: #e10600; border-radius: 10px; box-shadow: 0 0 10px #e10600;"></div>
            </div>
            <p style="margin-top: 5px;">XP: 0 / 100</p>
        </div>
    </div>
@endsection