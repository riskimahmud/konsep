<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<livewire:layouts.admin.head />

<body class="sidebar-mini sidebar-collapse sidebar-closed text-sm accent-{{ ApplicationHelper::dark_mode() ? "white" : "dark" }} {{ ApplicationHelper::dark_mode() ? "dark-mode" : "" }}" style="height: auto;">
    <!-- Site wrapper -->
    <div class="wrapper" data-no-turbolink ="false">
        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__wobble" src="{{ ApplicationHelper::company_photo() == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . ApplicationHelper::company_photo()) }}" alt="{{ ApplicationHelper::company_name() }}" height="60" width="60">
        </div>
        <!-- Navbar -->
        <livewire:layouts.admin.navbar />
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <livewire:layouts.admin.sidebar />

        <!-- Content Wrapper. Contains page content -->
        {{ $slot }}        
        <!-- /.content-wrapper -->

        <livewire:layouts.admin.footer />

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->

        <!-- Button Back-To-Top -->
        <a id="back-to-top" href="#" class="btn bg-{{ ApplicationHelper::color() }} back-to-top" role="button" aria-label="Scroll to top">
            <i class="fas fa-chevron-up"></i>
        </a>        
        <!-- /.button back-to-top -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.1.0/js/adminlte.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- Select 2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    {{-- <script src="../../dist/js/demo.js"></script> --}}
    @livewireScripts
    <!-- Turbolinks-->
    {{-- <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js" data-turbolinks-eval="false" data-turbo-eval="false"></script> --}}

    <script>
        var _0x2e59 = ["\x25\x63\x41\x6C\x69\x20\x4B\x61\x68\x61\x72\x75",
            "\x63\x6F\x6C\x6F\x72\x3A\x67\x72\x65\x65\x6E\x3B\x20\x66\x6F\x6E\x74\x2D\x73\x69\x7A\x65\x3A\x32\x35\x70\x78",
            "\x6C\x6F\x67"
        ];
        console[_0x2e59[2]](_0x2e59[0], _0x2e59[1])
    </script>

    <!-- Load More Data Table-->
    <script type="text/javascript">
        window.onscroll = function(ev) {
            if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                window.livewire.emit('load-more');
            }
        };
   </script>

    <!-- SweetAlert2 Event Confirm-->
    <script>
        window.addEventListener('swal:success', event => {
            swal({
            title: event.detail.message,
            text: event.detail.text,
            icon: event.detail.type,
            }).then((result) => {
                if (result) {
                    window.livewire.emit('index');
                }
            });
        });

        window.addEventListener('swal:info', event => {
            swal({
            title: event.detail.message,
            text: event.detail.text,
            icon: event.detail.type,
            });
        });

        window.addEventListener('swal:failed', event => {
            swal({
            title: event.detail.message,
            text: event.detail.text,
            icon: event.detail.type,
            }).then((result) => {
                if (result) {
                    window.livewire.emit('index');
                }
            });
        });

        window.addEventListener('swal:confirm', event => {
            swal({
            title: event.detail.message,
            text: event.detail.text,
            icon: event.detail.type,
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
            if (willDelete) {
                window.livewire.emit('remove');
            }
            });
        });

        window.addEventListener('swal:confirmwarning', event => {
            swal({
            title: event.detail.message,
            text: event.detail.text,
            icon: event.detail.type,
            buttons: true,
            dangerMode: true,
            })
            .then((willDelete) => {
            if (willDelete) {
                window.livewire.emit('warning');
            }
            });
        });
    </script>
    @stack('javascripts')
</body>

</html>
