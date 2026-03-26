@extends("layout.main")
@section("content")

<div class="row">
<div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">ajouter un stagiaire</h4>
                    <a href="/students" class="text-dark ms-auto mb-3 mb-sm-0"> List des filieres</a>
                    <p class="card-description"> ecole </p>
                    <form class="forms-sample" action="/students" enctype="multipart/form-data" method="post">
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
                        <label for="exampleInputName1">Image</label>
                        <input type="file" class="form-simple"  name="path" id="path" >
                      </div>
                      <div class="form-group">
                        <label for="exampleInputName1">firstname</label>
                        <input type="text" class="form-control" name="firstname" id="exampleInputName1" placeholder="firstname">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputName1">lastname</label>
                        <input type="text" class="form-control" name="lastname" id="exampleInputName1" placeholder="lastname">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputName1">age</label>
                        <input type="text" class="form-control" name="age" id="exampleInputName1" placeholder="age">
                      </div>


                      <div class="form-group">
                        <label for="exampleSelectGender">Ecole</label>
                        <select class="form-select" name="school_id" id="exampleSelectGender">
                          @foreach($allSchools as $school)  
                               <option value="{{$school->id}}">{{$school->name}}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="exampleSelectGender">Filiere</label>
                        <select class="form-select" name="sector_id" id="exampleSelectGender">
                          @foreach($allSectors as $sector)  
                               <option value="{{$sector->id}}">{{$sector->name}}</option>
                          @endforeach
                        </select>
                      </div>
                      

                      <button type="submit" class="btn btn-primary me-2">Submit</button>
                      <button class="btn btn-light" >Cancel</button>
                      
                    </form>
                  </div>
                </div>
              </div>
              </div>
@endsection