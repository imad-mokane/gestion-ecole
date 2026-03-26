@extends("layout.main")
@section("content")
 <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">List des stagiaire</h4>
                      <a href="/students/create" class="text-dark ms-auto mb-3 mb-sm-0"> Create un stagiaire</a>
                    </div>
                    <form method="GET" action="{{ url('students') }}" class="row g-2 mb-3">
                      <div class="col-auto">
                        <input type="text" name="firstname" class="form-control" placeholder="Firstname" value="{{ request('firstname') }}">
                      </div>
                      <div class="col-auto">
                        <input type="text" name="lastname" class="form-control" placeholder="Lastname" value="{{ request('lastname') }}">
                      </div>
                      <div class="col-auto">
                        <input type="number" min="20" max="30" name="min_age" class="form-control" placeholder="Âge min" value="{{ request('min_age') }}">
                      </div>
                      <div class="col-auto">
                        <input type="number" min="20" max="30" name="max_age" class="form-control" placeholder="Âge max" value="{{ request('max_age') }}">
                      </div>
                      <div class="col-auto">
                        <select name="sector_id" class="form-control">
                          <option value="">Tous les secteurs</option>
                          @foreach($allSectors as $sector)
                            <option value="{{ $sector->id }}" {{ request('sector_id') == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-auto">
                        <select name="school_id" class="form-control">
                          <option value="">Toutes les écoles</option>
                          @foreach($allSchools as $school)
                            <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="{{ url('students') }}" class="btn btn-secondary">Réinitialiser</a>
                      </div>
                    </form>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        @if(session('success'))
                          <div class="alert alert-success">
                            {{session('success')}}
                          </div>
                        @endif
                        <thead>
                          <tr>
                            <th class="font-weight-bold">image</th>
                            <th class="font-weight-bold">stagiaire ID</th>
                            <th class="font-weight-bold">firstname</th>
                            <th class="font-weight-bold">lastname</th>
                            <th class="font-weight-bold">Age</th>
                            <th class="font-weight-bold">ecole</th>
                            <th class="font-weight-bold">filiere</th>
                            <th class="font-weight-bold">Created at</th>
                            <th class="font-weight-bold">Updated at</th>
                            <th class="font-weight-bold">Update </th>
                            <th class="font-weight-bold">delete</th>
                          </tr>
                        </thead>
                        <tbody>
                             @foreach($students as $student)

<tr>
    <td>
      @if($student->path)
      <img src="/storage/{{$student->path}}" />
      @else
      <img src="/assets/images/no taswir.png" />
      @endif
    </td>
    <td>{{ $student->id }}</td>
    <td>{{ $student->firstname }}</td>
    <td>{{ $student->lastname }}</td>
    <td>{{ $student->age }}</td>
    <td>{{ $student->school->name ?? 'N/A' }}</td>
    <td>{{ $student->sector->name ?? 'N/A' }}</td>
    <td>{{ $student->created_at }}</td>
    <td>{{ $student->updated_at }}</td>
    <td>
      <form method="POST" action="/students/{{$student->id}}/edit">
                                        <input type="submit" value="Updated"/>                                       
                                    </form>
                            <td>
                            

                                    <form method="POST" action="/students/{{$student->id}}">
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
                        {{$students->links()}}
                      </nav>
                    </div>
                  </div>
                </div>
              </div>
            </div>                      
@endsection