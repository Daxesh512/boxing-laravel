<x-admin_header>
    <x-slot:title>ufc form</x-slot:title>

    </x-admin_header>

<x-admin_nav></x-admin_nav>


        <div id="page-wrapper">
            <a href="{{route('ufcform.create')}}" class="btn btn-dark text-gray">create form</a>
            <div id="page-inner">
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

                    </tbody>
                </table>

            </div>
        </div>



        <x-admin_footer></x-admin_footer>
