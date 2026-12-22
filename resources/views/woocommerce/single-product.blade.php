{{--
Strona wydarzenia (produkt WooCommerce) — układ jak w motywie SMSK.
Dane: App\View\Composers\Product.
--}}

@extends('layouts.app')

@section('content')
@while(have_posts()) @php(the_post())

<!--- product banner -->
<section class="s-product-banner relative overflow-hidden text-white">
	@if (!empty($event['image_id']))
	<div class="__bg absolute inset-0">
		{!! wp_get_attachment_image($event['image_id'], 'full', false, ['class' => 'size-full! object-cover', 'alt' => '']) !!}
	</div>
	@endif

	<div class="__wrapper c-main relative z-10 -spt pb-26 flex flex-col gap-12">
		<div class="__headline flex flex-wrap items-center justify-between gap-4">
			<div class="__title">
				<h1 class="text-h2 text-white">
					@if (!empty($event['subtitle']))
					{{ $event['subtitle'] }}<br>
					@endif
					<span class="__accent">{{ $event['title'] }}</span>
				</h1>
			</div>

			@if (!empty($event['certificate']['img']))
			<div class="__certificates flex items-center gap-6">
				@if (!empty($event['certificate']['link']))
				<a href="{{ $event['certificate']['link'] }}" target="_blank" rel="noopener">
					<img class="h-18! w-auto object-contain" src="{{ $event['certificate']['img'] }}" alt="Certyfikat" />
				</a>
				@else
				<img class="h-18! w-auto object-contain" src="{{ $event['certificate']['img'] }}" alt="Certyfikat" />
				@endif
			</div>
			@endif
		</div>

		@if (!empty($event['place_name']) || !empty($event['date']))
		<div class="__tiles grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-8">
			@if (!empty($event['place_name']))
			<div class="__tile flex items-start gap-6 p-8">
				<img class="size-12 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/place.svg" alt="" />
				<div class="flex flex-col gap-4">
					<p class="__label">Miejsce</p>
					<p class="text-h6">{{ $event['place_name'] }}</p>
					@if (!empty($event['place_address']))
					<p class="__muted">{{ $event['place_address'] }}</p>
					@endif
				</div>
			</div>
			@endif

			@if (!empty($event['date']))
			<div class="__tile flex items-start gap-6 p-8">
				<img class="size-12 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/date.svg" alt="" />
				<div class="flex flex-col gap-4">
					<p class="__label">Data</p>
					<p class="text-h6">{{ $event['date'] }}</p>
					@if (!empty($event['time']))
					<p class="__muted">{{ $event['time'] }}</p>
					@endif
				</div>
			</div>
			@endif
		</div>
		@endif
	</div>
</section>

<!--- product description -->
<section class="s-product-description relative text-white">
	<div class="__wrapper c-main pb-26 grid grid-cols-1 items-start gap-14 lg:grid-cols-3">
		<div class="__left flex flex-col gap-8 lg:col-span-2">
			<div class="__txts">
				<h2 class="text-h5 text-white m-header">O wydarzeniu</h2>
				@if (!empty($event['short_description']))
				<div class="__entry">
					{!! $event['short_description'] !!}
				</div>
				@endif
				@if (!empty($event['description']))
				<div class="__entry">
					{!! $event['description'] !!}
				</div>
				@endif
			</div>

			@if (!empty($event['includes']))
			<div class="__points flex flex-col gap-4">
				@if (!empty($event['includes_header']))
				<p class="__points-header">{{ $event['includes_header'] }}</p>
				@endif
				<ul class="grid grid-cols-1 gap-6 md:grid-cols-2">
					@foreach ($event['includes'] as $item)
					<li class="flex items-center gap-2 text-white">
						<span class="__check flex size-7 shrink-0 items-center justify-center rounded-full" aria-hidden="true">
							<svg class="size-3.5" viewBox="0 0 14 14" fill="currentColor"><path d="M12.0081 3.46347C11.6832 3.13781 11.1555 3.13802 10.8302 3.46347L5.52871 8.77007L3.17244 6.41163C2.84708 6.08597 2.31968 6.08597 1.99432 6.41163C1.66896 6.73729 1.66896 7.26519 1.99432 7.59085L4.93953 10.5388C5.10211 10.7015 5.31529 10.7831 5.52849 10.7831C5.74169 10.7831 5.95507 10.7017 6.11765 10.5388L12.0081 4.64267C12.3334 4.31724 12.3334 3.78912 12.0081 3.46347Z"/></svg>
						</span>
						{{ $item['text'] }}
					</li>
					@endforeach
				</ul>
			</div>
			@endif

			@if (!empty($partners))
			<div class="__partners flex flex-col gap-8 pt-12">
				<h2 class="text-h6 text-white">Partnerzy wydarzenia</h2>
				<div class="__groups grid grid-cols-1 gap-8 sm:grid-cols-2">
					@foreach ($partners as $group)
					<div class="__group flex flex-col gap-4">
						<p class="__label">{{ $group['title'] }}</p>
						<div class="__logos flex flex-wrap gap-4">
							@foreach ($group['logos'] as $partner_logo)
							<div class="__logo flex h-20 w-36 items-center justify-center bg-white p-3">
								<img class="size-full! object-contain" src="{{ $partner_logo['url'] }}" alt="{{ $partner_logo['alt'] }}" />
							</div>
							@endforeach
						</div>
					</div>
					@endforeach
				</div>
			</div>
			@endif
		</div>

		<aside class="__card flex flex-col gap-8 px-8 py-12">
			<p class="text-h6">Dołącz do wydarzenia</p>

			@if (!empty($event['place_name']) || !empty($event['date']))
			<div class="__info flex flex-col gap-4 pt-8">
				@if (!empty($event['place_name']))
				<div class="flex items-start gap-4">
					<img class="size-8 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/place.svg" alt="" />
					<div class="flex flex-col gap-2">
						<p class="font-semibold">{{ $event['place_name'] }}</p>
						@if (!empty($event['place_address']))
						<p class="__muted text-sm">{{ $event['place_address'] }}</p>
						@endif
					</div>
				</div>
				@endif
				@if (!empty($event['date']))
				<div class="flex items-start gap-4">
					<img class="size-8 shrink-0" src="{{ get_template_directory_uri() }}/resources/images/date.svg" alt="" />
					<div class="flex flex-col gap-2">
						<p class="font-semibold">{{ $event['date'] }}</p>
						@if (!empty($event['time']))
						<p class="__muted text-sm">{{ $event['time'] }}</p>
						@endif
					</div>
				</div>
				@endif
			</div>
			@endif

			@if (!empty($event['price']))
			<div class="__price flex flex-col gap-2 pt-6">
				<p>Cena za osobę</p>
				<p class="text-h5">{!! $event['price'] !!}</p>
			</div>
			@endif

			<div class="__buttons flex flex-col gap-4">
				@if (!empty($event['open']))
				<a class="main-btn w-full! text-center" href="{{ $event['cart_url'] }}">Zarejestruj się</a>
				@elseif (!empty($event['status']))
				<p>{{ $event['status'] }}</p>
				@endif
				@if (!empty($event['program_url']))
				<a class="white-btn w-full! text-center" href="{{ $event['program_url'] }}" target="_blank" rel="noopener">Pobierz program</a>
				@endif
			</div>
		</aside>
	</div>
</section>

@endwhile
@endsection
