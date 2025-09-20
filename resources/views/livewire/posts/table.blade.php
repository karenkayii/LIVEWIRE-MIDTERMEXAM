<div>
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">ID</th>
                <th class="p-2">Title</th>
                <th class="p-2">Content</th>
                <th class="p-2">Status</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                <livewire:posts.table-row :post="$post" :key="$post->id" />
            @endforeach
        </tbody>
    </table>
</div>
