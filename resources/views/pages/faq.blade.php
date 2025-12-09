@extends('layouts.app')

@section('title', 'FAQ - Gatherly')

@section('content')
<style>
    /* Ajusta o scroll para os títulos das categorias */
    h3[id^="accordion-"] {
        scroll-margin-top: 150px; /* Ajusta conforme a altura do teu navbar fixo */
    }
</style>

<div class="container py-4">
    <!-- Caixa principal -->
    <div class="card shadow-sm p-4 mb-4">
        <div class="row">
            <!-- Coluna das categorias -->
            <div class="col-md-3 mb-3">
                <div class="card border-secondary p-3">
                    <h5 class="mb-3">Categorias</h5>
                    <ul class="list-group list-group-flush">
                        @foreach ($categories as $categoryIndex => $category)
                            <li class="list-group-item">
                                <a href="#accordion-{{ $categoryIndex }}">{!! $category['name'] !!}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Coluna principal com FAQ -->
            <div class="col-md-9">
                <h1 class="mb-3">Frequently Asked Questions</h1>
                <p>Encontre respostas para as perguntas mais frequentes sobre a <b>Gatherly</b>. Procure por categoria na caixa da esquerda.</p>

                @foreach ($categories as $categoryIndex => $category)
                    <h3 class="mt-4" id="accordion-{{ $categoryIndex }}">{!! $category['name'] !!}</h3>

                    <div class="accordion mb-3" id="accordion-{{ $categoryIndex }}-faq">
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
                                     data-bs-parent="#accordion-{{ $categoryIndex }}-faq">
                                    <div class="accordion-body">
                                        {!! $faq['answer'] !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach

            </div>
        </div>
    </div>

</div>
@endsection
