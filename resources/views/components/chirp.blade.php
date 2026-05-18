<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
  </head>

  <body>
    @props(['chirp'])

    <div class="card bg-base-100 shadow">
      <div class="card-body">
        <div class="flex space-x-3">
          @if ($chirp->user)
            <div class="avatar">
              <div class="size-10 rounded-full">
                <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}"
                  alt="{{ $chirp->user->name }}'s avatar" class="rounded-full" />
              </div>
            </div>
          @else
            <div class="avatar placeholder">
              <div class="size-10 rounded-full">
                <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                  alt="Anonymous User" class="rounded-full" />
              </div>
            </div>
          @endif

          <div class="min-w-0 flex-1">
            <div class="flex w-full justify-between">
              <div class="flex items-center gap-1">
                <span class="text-sm font-semibold">{{ $chirp->user ? $chirp->user->name : 'Anonymous' }}</span>
                <span class="text-base-content/60">·</span>
                <span class="text-base-content/60 text-sm">{{ $chirp->created_at->diffForHumans() }}</span>
                @if ($chirp->updated_at->gt($chirp->created_at->addSeconds(5)))
                  <span class="text-base-content/60">·</span>
                  <span class="text-base-content/60 text-sm italic">edited</span>
                @endif
              </div>

              <!-- Replace the temporary @php block and $canEdit check with: -->
              @can('update', $chirp)
                <div class="flex gap-1">
                  <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs">
                    Edit
                  </a>
                  <form method="POST" action="/chirps/{{ $chirp->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this chirp?')"
                      class="btn btn-ghost btn-xs text-error">
                      Delete
                    </button>
                  </form>
                </div>
              @endcan
            </div>
            <p class="mt-1">{{ $chirp->message }}</p>
          </div>
        </div>
      </div>
    </div>
  </body>

</html>
