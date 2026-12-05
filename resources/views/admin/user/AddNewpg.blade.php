@include('admin.header')
                  <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                   <h5> ADD New PG</h5>
                                </div>
                                <div class="card-body">  
                                    <div class="row">
                                        <div class="col-lg-6">
                                        <form action="{{ route('admin.new-save-pg') }}" method="POST">
                                                        @csrf
                                                        <div class="mb-3 row">
                                                            <label class="col-sm-2 form-label text-end">Pg Name</label>
                                                            <div class="col-sm-10">
                                                                <input class="form-control" name="pgname" type="text" placeholder="Enter pg Name" id="pgname">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <label class="col-sm-2 form-label text-end">Pg Code</label>
                                                            <div class="col-sm-10">
                                                                <input class="form-control" name="pgcode" type="text" placeholder="Enter Pg Code" id="pgcode">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <label class="col-sm-2 form-label text-end"></label>
                                                            <div class="col-sm-10">
                                                                <button class="btn btn-success" type="submit">Save</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                
                                        </div>
                                    </div>                                                                      
                                </div>
                            </div>
                        </div>
                    </div>
@include('admin.footer')