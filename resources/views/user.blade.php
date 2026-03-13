<table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>active</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->active}}</td>

                <td>
                    @if(auth()->user()->can('edit-users'))
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">Edit</a>
                    @else
                        <button class="btn btn-primary" disabled title="You don't have permission">Edit</button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
