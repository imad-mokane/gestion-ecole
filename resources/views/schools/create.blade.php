@extends("layout.main")
@section("content")
<div class="row">
<div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">ajouter une ecole</h4>
                    <p class="card-description"> ecole </p>
                    <form class="forms-sample" action="/schools" method="post">
                        @csrf 
                        @if($errors->any())
                        <div class='alert alert-danger'>
                        <ul>
                          @foreach($errors->all() as $error)
                          <li>{{$error}}</li>
                          @endforeach
                        </ul>  
                      </div>
                      @endif
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" name="name" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail3">Max</label>
                        <input type="text" class="form-control" name="max" id="exampleInputEmail3" placeholder="Max">
                      </div>
                      <button type="submit" class="btn btn-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
              </div>
@endsection