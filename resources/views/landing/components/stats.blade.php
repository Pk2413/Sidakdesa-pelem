<section id="stats" class="stats section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
            @php
                $stats = [
                    ['end' => 232, 'label' => 'Clients'],
                    ['end' => 521, 'label' => 'Projects'],
                    ['end' => 1453, 'label' => 'Hours Of Support'],
                    ['end' => 32, 'label' => 'Workers'],
                ];
            @endphp
            @foreach ($stats as $s)
                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="{{ $s['end'] }}"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p>{{ $s['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
