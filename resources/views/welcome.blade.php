<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Student Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
  @keyframes slideDown {
    0% {
      transform: translateY(-40px);
      opacity: 0;
    }

    100% {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .animate-slideDown {
    animation: slideDown 0.5s ease-out forwards;
  }
</style>

<body class="bg-gray-100">

  <!-- FLASH MESSAGE -->
  @if(session('success') || session('deleteSubject') || session('subjectAdd') || session('DeleteStudent'))
  <div class="flash_msg fixed top-5 left-1/2 -translate-x-1/2 sm:left-auto sm:right-5 sm:translate-x-0 
              w-[90%] sm:w-96 p-3 bg-green-300 text-green-700 rounded-lg text-center font-bold shadow-lg z-50 
              transform transition-all duration-500 ease-out 
              translate-y-[-40px] opacity-0 animate-slideDown">
    {{ session('success') ?? session('deleteSubject') ?? session('subjectAdd') ?? session('DeleteStudent') }}
  </div>
  @endif

  <div class="max-w-7xl mx-auto p-4 sm:p-6">

    <div class="grid grid-cols-1 lg:grid-cols-6 gap-4">

      <!-- LEFT FORM -->
      <div class="bg-white p-5 rounded-2xl shadow-lg col-span-1 lg:col-span-1 h-fit lg:sticky lg:top-6">
        <h2 class="text-lg sm:text-xl font-semibold mb-4 text-gray-800">Add Student</h2>

        <form method="POST" action="/add-student" enctype="multipart/form-data">
          @csrf

          <input type="text" name="name" placeholder="Name"
            class="w-full mb-3 px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

          <input type="email" name="email" placeholder="Email"
            class="w-full mb-3 px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

          <input type="number" name="age" placeholder="Age"
            class="w-full mb-3 px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

          <input type="text" name="subjects" placeholder="Subject"
            class="w-full mb-3 px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

          <input type="number" name="marks" placeholder="Marks"
            class="w-full mb-3 px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">

          <input type="file" name="profile"
            class="w-full mb-4 text-xs border rounded-lg p-1">

          <button class="bg-blue-600 hover:bg-blue-700 text-white w-full py-2 rounded-lg transition text-sm">
            Add Student
          </button>
        </form>
      </div>

      <!-- RIGHT TABLE -->
      <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg col-span-1 lg:col-span-5">

        <div class="flex flex-col sm:flex-row justify-between gap-3 sm:items-center mb-4">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800">Student List</h2>

          <form method="GET" class="flex border rounded-lg overflow-hidden w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}"
              placeholder="Search..."
              class="px-3 py-2 outline-none text-sm w-full sm:w-48">
            <button class="bg-gray-800 text-white px-3 text-sm">Search</button>
          </form>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
          <table class="min-w-[900px] w-full text-sm text-left">

            <thead class="bg-gray-900 text-white text-xs uppercase">
              <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">File</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Age</th>
                <th class="px-4 py-3">Subjects</th>
                <th class="px-4 py-3">Add</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3 text-center">Action</th>
              </tr>
            </thead>

            <tbody class="divide-y">

              @foreach($students as $student)
              <tr class="hover:bg-gray-50 transition">

                <td class="px-4 py-3 font-medium">{{ $student->id }}</td>

                <td class="p-2">
                  @if($student->PROFILE)
                  @php $ext = pathinfo($student->PROFILE, PATHINFO_EXTENSION); @endphp

                  @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                  <img src="{{ asset('uploads/' . $student->PROFILE) }}"
                    class="w-12 h-12 object-cover rounded-lg border">
                  @elseif(strtolower($ext) == 'pdf')
                  <a href="{{ asset('uploads/' . $student->PROFILE) }}" target="_blank"
                    class="text-blue-600 text-xs underline">View PDF</a>
                  @else
                  <span class="text-gray-400 text-xs">No File</span>
                  @endif
                  @else
                  <span class="text-gray-400 text-xs">No File</span>
                  @endif
                </td>

                <td class="px-4 py-3 font-semibold">{{ $student->name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $student->email }}</td>
                <td class="px-4 py-3">{{ $student->age }}</td>

                <!-- SUBJECTS -->
                <td class="px-4 py-3">
                  @if($student->subjects->count())
                  <div class="flex flex-col gap-2">
                    @foreach($student->subjects as $sub)
                    <div class="flex justify-between items-center bg-gray-100 px-2 py-1 rounded text-xs">
                      <span>{{ $sub->subject }} - {{ $sub->marks }}</span>

                      <form action="/delete-subject/{{ $sub->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:text-red-700">✖</button>
                      </form>
                    </div>
                    @endforeach
                  </div>
                  @else
                  <span class="text-gray-400 text-xs">No Subjects</span>
                  @endif
                </td>

                <!-- ADD SUBJECT -->
                <td class="px-2 py-3">
                  <form method="POST" action="/add-subject" class="flex flex-col gap-1 w-28">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">

                    <input type="text" name="subject" placeholder="Subject"
                      class="border px-2 py-1 rounded text-xs">

                    <input type="number" name="marks" placeholder="Marks"
                      class="border px-2 py-1 rounded text-xs">

                    <button
                      @if($student->subjects->count() >= 5) disabled @endif
                      class="bg-green-500 text-white text-xs py-1 rounded
                      hover:bg-green-600 disabled:bg-gray-400 disabled:cursor-not-allowed">
                      Add
                    </button>
                  </form>
                </td>

                <td class="px-4 py-3 text-xs text-gray-500">
                  {{ $student->created_at->format('d M Y') }}
                </td>

                <!-- ACTION -->
                <td class="px-4 py-3 text-center">
                  <div class="flex justify-center gap-3">

                    <a href="/edit-student/{{ $student->id }}"
                      class="text-blue-600 hover:scale-110 transition">
                      ✏️
                    </a>

                    <form action="/delete-student/{{ $student->id }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button class="text-red-500 hover:scale-110 transition">
                        🗑️
                      </button>
                    </form>

                  </div>
                </td>

              </tr>
              @endforeach

            </tbody>
          </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-6">
          {{ $students->links() }}
        </div>

      </div>
    </div>
  </div>

  <!-- AUTO HIDE FLASH -->
  <script>
    setTimeout(() => {
      let msg = document.querySelector('.flash_msg')
      if (msg) msg.style.display = 'none';
    }, 3000);
  </script>

</body>
</html>