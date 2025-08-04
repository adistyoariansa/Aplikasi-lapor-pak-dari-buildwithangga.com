@extends('layouts.admin')

@section('title', 'Tambah Data progress laporan')


@section('content')

<a href="{{route('admin.report-status.index')}}" class="btn btn-danger mb-3">Kembali</a>



<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Data Progres Laporan {{$report->code}} </h6>
    </div>
    <div class="card-body">
        <form action="{{route('admin.report-status.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="report_id" value="{{$report->id}}">

            <div class="form-group">
                <label for="image">Bukti</label>
                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
                @error('image')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select name="status" class="form-control @error('status') is-invalid @enderror ">
                    <option value="delivered"> @if(old('status') == 'delivered') selected @endif>   
                       Delivered
                    </option>

                     <option value="in_process"> @if(old('status') == 'in_process') selected @endif>   
                       in process
                     </option>

                     <option value="completed"> @if(old('status') == 'completed') selected @endif>   
                        completed
                     </option>
  
                     <option value="rejected"> @if(old('status') == 'rejected') selected @endif>   
                       rejected
                     </option>

                </select>
                
                @error('status')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Desekripsi</label>
                <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" 
                value="{{old ('description')}}" rows="5"> {{old ('description')}}</textarea>
                @error('description')
                <div class="invalid-feedback">
                    {{$message}}
                </div>

                @enderror
            </div>

            
             
            <button type="submit" class="btn btn-primary">submit</button>
        </form>
    </div>           
</div>
@endsection