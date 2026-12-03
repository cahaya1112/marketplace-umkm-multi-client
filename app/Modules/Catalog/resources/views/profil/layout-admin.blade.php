{{-- Layout profil untuk super admin: memakai menu sidebar yang sama dengan halaman admin lain. --}}
@php
    $menu = \App\Support\MenuSuperAdmin::buat('profil');
    $brandSub = 'Super Admin';
@endphp
@extends('layouts.dasbor')