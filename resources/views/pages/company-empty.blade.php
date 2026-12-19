@extends('layouts.company')

@section('content')
    <section class="section" style="min-height:70svh;display:flex;align-items:center">
        <div class="wrap" style="text-align:center">
            <span class="eyebrow">{{ __('ui.company.group') }}</span>
            <h2 style="margin-bottom:1rem">{{ $company->t('name') }}</h2>
            <p style="max-width:52ch;margin:0 auto 1.6rem">{{ __('ui.company.empty_text') }}</p>
            <a href="{{ route('login') }}" class="btn btn-outline">{{ __('ui.footer.admin') }}</a>
        </div>
    </section>
@endsection
