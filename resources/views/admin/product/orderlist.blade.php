@include('admin.header')
 <style>

 </style>
<div class="row">
   <div class="col-lg-12 ">
      <div class="card ">
         <div class="card-header" style="width: 100%; display: block;">
             <div class="row" style="align-items: center;">
                 <div class="col-md-6 col-sm-12">
                      <h4 class="card-title">Order List</h4>
                 </div>
               
             </div>
         </div>
         
<div class="card-body p-4">
    <!-- Scrollable table wrapper -->
    <div data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0" class="scrollspy-example" tabindex="0">
        <div class="table-responsive">
            <table datatable id="" class="table border table-striped table-bordered display text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NAME</th>
                        <th>PRODUCT NAME</th>
                        <th>ORDER ID</th>
                        <th>MOBILE</th>
                        <th>QUANTITY</th>
                        <th>PRICE</th>
                        <th>ADDRESS</th>
                        <th>STATE</th>
                        <th>DISTRICT</th>
                        <th>PINCODE</th>
                    </tr>
                </thead>
                @php
                    $i = 0;
                @endphp
                <tbody>
                    @foreach($orders as $dataa)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>{{ $dataa->name }}</td>
                        <td>{{ $dataa->product->name }}</td>
                        <td>{{ $dataa->orderid }}</td>
                        <td>{{ $dataa->mobile }}</td>
                        <td>{{ $dataa->quantity }}</td>
                        <td>{{ $dataa->quantity * $dataa->product->price }}</td>
                        
                        @php
                            $words = explode(' ', $dataa->address);
                            $wordCount = count($words);
                            $output = '';
    
                            for ($j = 0; $j < $wordCount; $j += 5) {
                                $chunk = array_slice($words, $j, 5);
                                $output .= implode(' ', $chunk) . ' ';
                                if ($j + 5 < $wordCount) {
                                    $output .= '<br>';
                                }
                            }
                        @endphp
                        <td style="text-align: justify;">
                            <p>{!! trim($output) !!}</p>
                        </td>
                        <td>{{ $dataa->state }}</td>
                        <td>{{ $dataa->district }}</td>
                        <td>{{ $dataa->pincode }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
      </div>
   </div>
</div>

@include('admin.footer')