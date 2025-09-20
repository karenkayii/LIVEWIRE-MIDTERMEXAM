<div>
    <p class="text-blue-500 text-4xl">Users Table</p>

    <div class="w-full p-8">
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    
                @endforeach
            </tbody>
        </table>
    </div>
</div>
