<footer class="main-footer">
    <div class="float-right d-none d-sm-block">
        <b>Version</b> {{ $data->version }}
    </div>
    <strong>Copyright &copy; {{ date('Y') }} <a href="/" class="text-{{ ApplicationHelper::color() }}">{{ $data->name }}</a>.</strong> All rights
    reserved.
</footer>
