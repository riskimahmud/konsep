<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $orderId }} | Invoice Print</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 4 -->

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.1.0/css/adminlte.min.css">

    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <style>
        @media print {
            @page {
                size: 8.5in 5.5in;
                size: portrait;
            }
        }

    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Main content -->
        <section class="invoice">
            <!-- title row -->
            <div class="row">
                <div class="col-12">
                    <h2 class="page-header">
                        <img src="{{ ApplicationHelper::company_photo() == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/' . ApplicationHelper::company_photo()) }}"
                            alt="{{ ApplicationHelper::company_name() }}" width="50" height="50">
                        {{ ApplicationHelper::company_name() }}
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            <!-- info row -->
            <div class="row invoice-info">
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                    <b>No. Transaksi #{{ $orderId }}</b><br>
                    <b>Meja : </b>{{ $dataBilling->dinning_table_pos_title }}<br>
                    <b>Tanggal:</b> {{ date('d/M/Y H:i', strtotime($dateTransaction)) }}<br>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <!-- Table row -->
            <div class="row">
                <div class="">
                    <table class="table-striped table-sm">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $item)
                                <tr>
                                    <td>{{ $item->menu_pos_title }} <br> {{ $item->menu_pos_count }} x
                                        {{ $item->menu_pos_price }}</td>
                                    <td>{{ $item->menu_pos_count * $item->menu_pos_price }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td>Tidak Ada Transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row">
                <!-- accepted payments column -->
                <!-- /.col -->
                <div class="">

                    <div class="">
                        <table class="table-sm">
                            <tr>
                                <th>Item :</th>
                                <td>{{$data->sum('menu_pos_count')}}</td>
                            </tr>
                            <tr>
                                <th>Subtotal :</th>
                                <td>@currency($subTotalCount)</td>
                            </tr>
                            <tr>
                                <th>Diskon :</th>
                                <td>{{ $discount }}%</td>
                            </tr>
                            <tr>
                                <th>Total :</th>
                                <td>@currency($subTotalCount - (($subTotalCount * (int)$discount) / 100 ))</td>
                            </tr>
                            <tr>
                                <th>Bayar :</th>
                                <td>@currency($cash)</td>
                            </tr>
                            <tr>
                                <th>Kembalian :</th>
                                <td>@currency((($subTotalCount -(($subTotalCount * (int)$discount) / 100 )) - (int)$cash) * -1)</td>
                            </tr>
                        </table>
                        <h6><b>&nbsp&nbsp&nbspThank you for being part <br>&nbsp&nbsp&nbspof konsep syndrome</b></h6>
                    </div>
                </div>
                <!-- /.col -->
                <!-- /.col -->
            </div>
            <!-- /.col -->
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->

    <script type="text/javascript">
        window.addEventListener("load", window.print());
    </script>
</body>

</html>
