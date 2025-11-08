<x-admin_header>
<x-slot:title>admin Logo</x-slot:title>

</x-admin_header>

<x-admin_nav></x-admin_nav>


    <div id="page-wrapper">
        <div id="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <form action="{{ route('logoPost') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="exampleFormControlFile1">Logo file download</label>
                            <input type="file" class="form-control-file" name="logo-brand">
                        </div>
                        <button type="submit" class="btn btn-gray">Create</button>
                    </form>
                </div>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Image</th>
                        <th scope="col">Created_at</th>
                        <th scope="col">Updated_At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logoImage as $logo)
                        <tr>
                            <th scope="row">{{ $logo['id'] }}</th>
                            <td>{{ $logo['logo-brand'] }}</td>
                            <th scope="row">{{ $logo['created_at'] }}</th>
                            <td>{{ $logo['updated_at'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>



    <x-admin_footer></x-admin_footer>
