<div class="p-6 bg-white shadow rounded-lg">
    <div class="flex justify-between items-center">
        <h1 class="grow font-bold text-3xl">List</h1>
        <a href="{{ route('create.group') }}" class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
            Create Group
        </a>
    </div>

    @if ($users->isEmpty())
        <p class="text-gray-500">No User Exist</p>
    @else
        <ul class="divide-y divide-gray-200">
            @foreach ($groups as $group)
                <li class="py-2 flex justify-between items-center">
                    <a href="{{ route('chat.group', $group->id) }}" wire:navigate class="text-lg font-medium text-gray-800 hover:to-blue-500">
                        {{ $group->name }} (group)
                    </a>
                </li>
            @endforeach
            @foreach ($users as $user)
                <li class="py-2 flex justify-between items-center">
                    <a href="{{ route('chat', $user->id) }}" wire:navigate class="text-lg font-medium text-gray-800 hover:to-blue-500">
                        {{ $user->name }}
                    </a>
                    <span class="text-sm text-white font-bold p-2 rounded {{ $user->isOnline() ? 'bg-green-500' : "bg-gray-500" }}">
                        {{ $user->isOnline() ? "online" : "offline" }}
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
