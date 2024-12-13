@section('glossaryFilter')
    @php
        if(!empty($glossaryCategory))
            $categorySlug = $glossaryCategory->slug;
    @endphp
    <div class="alphabet-list">
        <button type="button" class="search-by-alpha">
            <span class="glossary-selected">{{ $glossaryCategory->name ?? 'A' }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="6">
                <path d="M1.073.25L-.018 1.341l4.586 4.586 4.586-4.586L8.063.25 4.568 3.745z" fill="#3a7af3"/>
            </svg>
        </button>
        <ul>
            <li>
                <a class="{{ $categorySlug === 'a' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'a']) }}">A</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'b' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'b']) }}">B</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'c' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'c']) }}">C</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'd' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'd']) }}">D</a>
            </li>
            <li>
                <a class="disable">E</a>
                {{--<a class="{{ $categorySlug === 'e' ? 'active' : '' }}" href="{{ route('glossary.category', ['categoryName' => 'e']) }}">E</a>--}}
            </li>
            <li>
                <a class="{{ $categorySlug === 'f' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'f']) }}">F</a>
            </li>
            <li>
                <a class="disable">G</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'h' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'h']) }}">H</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'i' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'i']) }}">I</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'j' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'j']) }}">J</a>
            </li>
            <li>
                <a class="disable" href="">K</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'l' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'l']) }}">L</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'm' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'm']) }}">M</a>
            </li>
            <li>
                <a class="disable" href="">n</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'o' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'o']) }}">o</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'p' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'p']) }}">p</a>
            </li>
            <li>
                <a class="disable" href="">q</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'r' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'r']) }}">r</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 's' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 's']) }}">s</a>
            </li>
            <li>
                <a class="disable" href="">t</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'u' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'u']) }}">u</a>
            </li>
            <li>
                <a class="disable" href="">v</a>
            </li>
            <li>
                <a class="{{ $categorySlug === 'w' ? 'active' : '' }}"
                   href="{{ route('glossary.category', ['categoryName' => 'w']) }}">w</a>
            </li>
            <li>
                <a class="disable" href="">x</a>
            </li>
            <li>
                <a class="disable" href="">y</a>
            </li>
            <li>
                <a class="disable" href="">z</a>
            </li>
        </ul>
    </div>
@endsection
