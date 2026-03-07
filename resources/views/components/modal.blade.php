<div id="movieModal" 
onclick="overlayClose(event)"
class="fixed  inset-0 bg-black bg-opacity-50 hidden items-center justify-center  z-50  p-4 ">

    <div class="bg-white rounded-lg max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 relative mt-16">

        <button onclick="closeModal()" 
        class="absolute top-2 right-3 text-gray-600 text-xl mb-4">
        ✕
        </button>

        <img id="modalPoster" class="w-full rounded mb-4 h-96  w-64 object-cover mx-auto">

        <div class="flex justify-between items-center">
           <h2 id="modalTitle" class="text-xl font-bold mb-2"></h2>
           <p class="text-sm text-gray-500 mb-2" id="modalDate"></p>
        </div>
        <p id="modalOverview" class="text-gray-700"></p>

     
    </div>

</div>