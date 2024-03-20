        <!-- Breadcrumb-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">HALAMAN UTAMA</a></li>
            <?php $segments = ''; ?>
            @for($i = 1; $i <= count(Request::segments()); $i++)
                <?php $segments .= '/'. Request::segment($i); ?>
                @if($i < count(Request::segments()))
                    <li class="breadcrumb-item">{{ strtoupper(Request::segment($i)) }}</li>
                @else
                    <li class="breadcrumb-item active">{{ strtoupper(Request::segment($i)) }}</li>
                @endif
            @endfor
          <!-- Breadcrumb Menu-->
          <li class="breadcrumb-menu d-md-down-none">
            <div class="btn-group" role="group" aria-label="Button group">
              <a class="btn" href="#">
                <i class="icon-speech"></i>
              </a>
              <a class="btn" href="./">
                <i class="icon-graph"></i> PAPAN PEMUKA</a>
              <a class="btn" href="#">
                <i class="icon-settings"></i> TETAPAN</a>
            </div>
          </li>
        </ol>