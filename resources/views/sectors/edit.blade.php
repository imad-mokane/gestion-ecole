@extends("layout.main")
@section("content")
<div class="row">
<div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">modifier une filiere</h4>
                    <a href="/sectors" class="text-dark ms-auto mb-3 mb-sm-0"> List des filieres</a>
                    <p class="card-description"> ecole </p>
                    <form class="forms-sample" action="/sectors/{{$sector->id}} " method="post">
                        @csrf 
                        @method('PUT')
                      <div class="form-group">
                        <label for="exampleInputName1">Name</label>
                        <input type="text" class="form-control" value="{{$sector->name}}" name="name" id="exampleInputName1" placeholder="Name">
                      </div>
                      <button type="submit" class="btn btn-primary me-2">Submit</button>
                      <button class="btn btn-light" >Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
              </div>
@endsection