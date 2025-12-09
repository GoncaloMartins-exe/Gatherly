@extends('layouts.app')

@section('title', 'FAQ - Gatherly')

@section('content')
<div class="container py-4">
    <div>
        <h1 class="mb-4">Frequently Asked Questions</h1>
        <p>Gatherly n essi oq snsei oq</p>
    </div>

    @foreach ($categories as $categoryIndex => $category)
        <h3 class="mt-4">{!! $category['name'] !!}</h3>

        <div class="accordion mb-3" id="accordion-{{ $categoryIndex }}">
            @foreach ($category['faqs'] as $faqIndex => $faq)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-{{ $categoryIndex }}-{{ $faqIndex }}">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse-{{ $categoryIndex }}-{{ $faqIndex }}"
                            aria-expanded="false"
                            aria-controls="collapse-{{ $categoryIndex }}-{{ $faqIndex }}">
                            {{ $faq['question'] }}
                        </button>
                    </h2>

                    <div id="collapse-{{ $categoryIndex }}-{{ $faqIndex }}"
                         class="accordion-collapse collapse"
                         aria-labelledby="heading-{{ $categoryIndex }}-{{ $faqIndex }}"
                         data-bs-parent="#accordion-{{ $categoryIndex }}">
                        <div class="accordion-body">
                            {!! $faq['answer'] !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @endforeach

</div>
@endsection