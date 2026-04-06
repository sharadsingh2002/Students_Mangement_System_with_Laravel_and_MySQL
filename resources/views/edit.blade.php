<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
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

<body class="bg-gray-100 p-6">

@if(session('deleteSubject'))
  <div class="flash_msg fixed top-8 left-[550px] w-96 p-3 bg-green-100 text-green-700 rounded-lg text-center font-bold shadow-lg z-50 
              transform transition-all duration-500 ease-out 
              translate-y-[-40px] opacity-0 animate-slideDown">
    {{ session('deleteSubject') }}
  </div>
  @endif

  <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Edit Student</h2>

    <form method="POST" action="/update-student/{{ $student->id }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <input type="text" name="name" value="{{ $student->name }}"
        class="w-full mb-3 p-2 border rounded">

      <input type="email" name="email" value="{{ $student->email }}"
        class="w-full mb-3 p-2 border rounded">

      <input type="number" name="age" value="{{ $student->age }}"
        class="w-full mb-3 p-2 border rounded">

      <h3 class="font-semibold mb-2">Subjects</h3>


      <div id="subjects_container">
        @foreach($student->subjects as $sub)
        <div class="flex gap-2 mb-3 items-center subject-row">

          <input type="hidden" name="subject_id[]" value="{{ $sub->id }}">

          <input type="text" name="subject[]" value="{{ $sub->subject }} "
            class="border p-2 w-1/2 rounded" required>

          <input type="number" name="marks[]" value="{{ $sub->marks }}"
            class="border p-2 w-1/2 rounded" required>
          <button type="button" class="action_btn text-xl font-bold"></button>
        </div>
        @endforeach
      </div>


      <input type="file" name="profile"
        class="w-full mb-3 p-2 border rounded">

      <button class="bg-green-500 text-white px-4 py-2 rounded w-full">
        Update
      </button>
    </form>
  </div>


  <script>
    function renderButtons() {
      let rows = document.querySelectorAll('.subject-row');

      rows.forEach((row, index) => {
        let btn = row.querySelector('.action_btn');

        if (index === 0) {
          btn.textContent = '+';
          btn.onclick = addRow;
        } else {
          btn.textContent = '-';
          btn.onclick = deleteRow;
        }
      });
      checkLimit()
    }


    function checkLimit() {
      let rows = document.querySelectorAll('.subject-row');
      let addBtn = document.querySelector('.subject-row .action_btn');

      if (rows.length >= 5) {
        addBtn.disabled = true;
        addBtn.classList.add('opacity-50', 'cursor-not-allowed')
      } else {
        addBtn.disabled = false;
        addBtn.classList.remove('opcaity-50', 'cursor-not-allowed')
      }
    }

    function addRow() {
      let row = this.closest('.subject-row');

      let newRow = document.createElement('div');
      newRow.className = "flex gap-2 mb-3 items-center subject-row";

      newRow.innerHTML = `
      <input type="hidden" name="subject_id[]" value="">

      <input type="text" name="subject[]" placeholder="Subject"
        class="border p-2 w-1/2 rounded">

      <input type="number" name="marks[]" placeholder="Marks"
        class="border p-2 w-1/2 rounded">

      <button type="button" class="action_btn text-xl font-bold"></button>
    `;

      row.after(newRow);
      renderButtons();
    }

    function deleteRow() {
      let row = this.closest('.subject-row');

      if (document.querySelectorAll('.subject-row').length > 1) {
        row.remove();
        renderButtons();
      }
    }
    renderButtons();


    setTimeout(() => {
      let msg = document.querySelector('.flash_msg')
      if (msg) msg.style.display = 'none';
    }, 3000);
  </script>

</body>

</html>