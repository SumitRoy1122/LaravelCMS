<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Shivaay CMS') }}</title>

    <!-- Fonts -->
    <meta name="theme-color" content="#ffffff">
    <!-- Vendors styles-->
   


     <link rel="stylesheet" href="{{ asset('assets/') }}/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/lineicons.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/fullcalendar.css" />
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/main.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" rel="stylesheet" />
    
    
    <!-- Scripts -->
    

</head>
<body>
    @if (Auth::check())
    <div id="preloader">
      <div class="spinner"></div>
    </div>
    <div id="app">
        @include('layouts.sidebar')
        <main class="main-wrapper">
            @include('layouts.topbar')
            @yield('content')
             @include('layouts.footer')
        </main>
    </div>
    @else
    <div id="app">
            @yield('content')
    </div>
    @endif
    
    
      <div class="modal" tabindex="-1" id="appPurposePopup">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body" id="appPurposePopupBody">
                <p>Modal body text goes here.</p>
              </div>
            </div>
          </div>
      </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@4.0.0/dist/jquery.min.js"></script>
    <script src="{{ asset('assets/') }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/') }}/js/Chart.min.js"></script>
    <script src="{{ asset('assets/') }}/js/dynamic-pie-chart.js"></script>
    <script src="{{ asset('assets/') }}/js/moment.min.js"></script>
    <script src="{{ asset('assets/') }}/js/fullcalendar.js"></script>
    <script src="{{ asset('assets/') }}/js/jvectormap.min.js"></script>
    <script src="{{ asset('assets/') }}/js/world-merc.js"></script>
    <script src="{{ asset('assets/') }}/js/polyfill.js"></script>
    <script src="{{ asset('assets/') }}/js/main.js"></script>
    <script src="https://cdn.tiny.cloud/1/krp4e80o2xt9fn4rttlmlx375e5bo1mtu4ob3o0jctaqac9m/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script>
      tinymce.init({
        selector: '.addContentEditor',
        plugins: [
          // Core editing features
          'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
          // Your account includes a free trial of TinyMCE premium features
          // Try the most popular premium features until Mar 26, 2026:
          'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [
          { value: 'First.Name', title: 'First Name' },
          { value: 'Email', title: 'Email' },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
        uploadcare_public_key: 'eb378a271107dc990d2e',
  });

      $(document).ready(function() {
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
          });
      });

      $(document).on('click','.actionbyajax',function(e){
        e.preventDefault();
        var title = $(this).data('title');
          $.ajax({
            method: "POST",
            url: $(this).attr('href')
          })
            .done(function( msg ) {
              $('#appPurposePopup').modal('show');
              $('#modalTitle').html(title);
              $('#appPurposePopupBody').html(msg);
            });
      })
    </script>
</body>
</html>
