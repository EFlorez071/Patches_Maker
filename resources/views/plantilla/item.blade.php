@push('estilos')
<link rel="stylesheet" href="{{asset('datatable/dataTables.bootstrap5.css')}}">
@endpush


@push('scripts')
<script src="{{asset('datatables/jquery-3.7.1.js')}}"></script>
<script src="{{asset('datatables/dataTables.js')}}"></script>
<script src="{{asset('datatables/dataTables.bootstrap5.js')}}"></script>
<script>
new DataTable('#tablaListado');
</script>
@endpush