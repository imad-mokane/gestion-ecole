@extends("layout.main")
@section("content")
 <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">List des filieres</h4>
                      <a href='{{route("sectors.create")}}'  class="text-dark ms-auto mb-3 mb-sm-0"> Create filiere</a>
                    </div>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        @if(session('success'))
                          <div class="alert alert-success">
                            {{session('success')}}
                          </div>
                        @endif
                        <thead>
                          <tr>
                            <th class="font-weight-bold">Ecole ID</th>
                            <th class="font-weight-bold">Nom</th>
                            <th class="font-weight-bold">Max efectif</th>
                            <th class="font-weight-bold">Created at</th>
                            <th class="font-weight-bold">Updated at</th>
                            <th class="font-weight-bold">Update </th>
                            <th class="font-weight-bold">delete</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($sectors as $sector)
                          <tr>
                            <td>{{ $sector->id}}</td>
                            <td>{{ $sector->name}}</td>
                            <td>{{ $sector->created_at}}</td>
                            <td>{{ $sector->updated_at}}</td>
                            <td><a href='{{route("sectors.destroy",["sector"=>$sector->id])}}'>Updated</a> </td>
                            <td><a href=>view</a></td>
                            <td>
                            

                                    <form method="POST" action='{{route("sectors.destroy",["sector"=>$sector->id])}}'>
                                        @csrf
                                        @method('DELETE')
                                        <input type="submit" value="Delete"/>
                                        
                                    </form>
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                    <div class="d-flex mt-4 flex-wrap align-items-center">
                      <p class="text-muted mb-sm-0">Showing 1 to 10 of 57 entries</p>
                      <nav class="ms-auto">
                        <ul class="pagination separated pagination-info mb-sm-0">
                          <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-left"></i></a></li>
                          <li class="page-item active"><a href="#" class="page-link">1</a></li>
                          <li class="page-item"><a href="#" class="page-link">2</a></li>
                          <li class="page-item"><a href="#" class="page-link">3</a></li>
                          <li class="page-item"><a href="#" class="page-link">4</a></li>
                          <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-right"></i></a></li>
                        </ul>
                      </nav>
                    </div>
                  </div>
                </div>
              </div>
            </div>                      
@endsection