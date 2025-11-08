<x-admin_header>
    <x-slot:title>ufc form create</x-slot:title>

    </x-admin_header>

<x-admin_nav></x-admin_nav>


        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-6">
                        <form action="{{ route('ufcform.store') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center justify-content-center">
                            @csrf
                            <h1 class="text-center">Form UFC</h1>
                            <div class="form-group">
                                <label for="exampleFormControlFile1">Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="form-group">
                                <label for="exampleFormControlFile1">short_content</label>
                                <input type="text" class="form-control" name="short_content">
                            </div>
                            <div class="form-group">
                                <label for="exampleFormControlFile1">Title</label>
                                <textarea name="content" id="" cols="30" rows="10" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleFormControlFile1">Logo file download</label>
                                <input type="file" class="form-control" name="logo-brand">
                            </div>
                            <button type="submit" class="btn btn-danger form-control">Create form</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <x-admin_footer></x-admin_footer>
