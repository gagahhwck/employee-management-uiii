<div class="row">
  <div class="my-2 col-lg-4 col-6 align-self-md-center d-flex justify-content-start">
      <span class="me-2 align-self-center">Rows per page:</span>
      <select class="per-page d-inline form-select form-select-sm border-0 me-3 pe-0" style="width: 65px">
          <option value="10" @if($paginator->per_page == 10) selected @endif>10</option>
          <option value="25" @if($paginator->per_page == 25) selected @endif>25</option>
          <option value="50" @if($paginator->per_page == 50) selected @endif>50</option>
          <option value="100" @if($paginator->per_page == 100) selected @endif>100</option>
          <option value="all" @if(request('get_all') == 'true') selected @endif>All</option>
      </select>
  </div>
  <div class="my-2 col-lg-4 col-6 align-self-md-center d-flex justify-content-lg-center justify-content-end">
      <a href="{{ str_replace($paginator->path,url()->current(),$paginator->prev_page_url) }}" class="me-3" data-bs-toggle="tooltip" title="Previous"><i class="fas fa-angle-left text-lighter align-self-end"></i></a>
      <span class="me-2 align-self-center">Page:</span>
      <select class="page-pagination d-inline form-select form-select-sm border-0 pe-0" style="width: 65px">
        @for ($i = 1; $i <= $paginator->last_page; $i++)
        <option value="{{ $i }}" @if($paginator->current_page == $i) selected @endif>{{ $i }}</option>
        @endfor
      </select>
      <a href="{{ str_replace($paginator->path,url()->current(),$paginator->next_page_url) }}" class="" data-bs-toggle="tooltip" title="Next"><i class="fas fa-angle-right text-lighter align-self-end"></i></a>
  </div>
  {{-- <a href="{{ str_replace($paginator->path,url()->current(),$paginator->prev_page_url) }}" class="ms-3 btn btn-icon btn-sm {{ $paginator->prev_page_url == null ? 'disabled' : '' }}">
      <i class="fas fa-chevron-left"></i>
  </a>
  <a href="{{ str_replace($paginator->path,url()->current(),$paginator->next_page_url)  }}" class="btn btn-icon btn-sm {{ $paginator->next_page_url == null ? 'disabled' : '' }}">
      <i class="fas fa-chevron-right"></i>
  </a> --}}
  <div class="my-2 col-lg-4 col-12 align-self-md-center d-flex justify-content-center justify-content-lg-end">
      <span>{{ $paginator->from }}-{{ $paginator->to }} of {{ $paginator->total }}</span>
  </div>
  {{-- <div class="my-2 col-lg-4 col-12 align-self-md-center d-flex justify-content-center justify-content-lg-end">
      <ul class="pagination mb-0">
          @foreach ($paginator->links as $key => $item)
              @php
                  $item->url = str_replace($paginator->path,url()->current(),$item->url);
                  if (count($paginator->links) == 15 && ($key == 4 || $key == 5 || $key == 9 || $key == 10)) {
                      continue;
                  }
              @endphp
              <li class="page-item @if(!$item->url) disabled @endif @if($item->active) active @endif">
                  <a {!! $paginator->current_page != $item->label ? 'href="'. str_replace($paginator->path,url()->current(),$item->url) .'"' : '' !!}  class="page-link">{!! str_replace('Next ','',str_replace(' Previous','',$item->label)) !!}</a>
              </li>
          @endforeach
      </ul>
  </div> --}}
</div>
