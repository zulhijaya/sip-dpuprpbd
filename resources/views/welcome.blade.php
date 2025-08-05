<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShippingForce Tracking</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

  <!-- Top Header Bar -->
  <div class="bg-[#1a1a1a] text-white text-xs px-6 py-2 flex justify-between items-center">
    <div>
      UK Contact Centre: Monday - Friday 9am - 5pm | Saturday 9am - 12 Noon GMT
    </div>
    <div class="space-x-2">
      <a href="#" class="hover:underline">Hello Maria</a>
      <span>|</span>
      <a href="#" class="hover:underline">Account Details</a>
      <span>|</span>
      <a href="#" class="hover:underline">My Orders</a>
      <span>|</span>
      <a href="#" class="hover:underline">Logout</a>
    </div>
  </div>

  <!-- Logo & Contact -->
  <div class="flex justify-between items-center bg-white p-6 shadow-md">
    <!-- Logo Area -->
    <div class="flex items-center gap-3">
      <div class="w-6 h-6 bg-gradient-to-tr from-red-500 via-yellow-400 to-blue-500 rotate-45"></div>
      <div class="text-2xl font-bold text-gray-800">Shipping<span class="text-blue-700">FORCE</span></div>
      <div class="ml-2 text-xs text-gray-500">On-Demand Shipping Platform</div>
    </div>

    <!-- Contact Info -->
    <div class="text-right">
      <div class="text-2xl font-semibold text-gray-800">0207 965 7571</div>
      <div class="text-xs text-gray-500">or call the local branch on 0333 050 4130</div>
    </div>
  </div>

  <!-- Main Section -->
  <div class="max-w-3xl mx-auto mt-6 bg-white shadow-md rounded-sm">
    <!-- Back Button -->
    <div class="text-right px-6 pt-4">
      <button class="bg-gray-700 text-white px-4 py-1 rounded hover:bg-gray-800 text-sm">Back</button>
    </div>

    <!-- Title -->
    <div class="px-6 pt-4 pb-2">
      <h2 class="text-2xl font-semibold">Shipment Tracking</h2>
      <p class="text-sm text-gray-600">We support 370 Shipping Providers Worldwide</p>
    </div>

    <!-- Status Bar -->
    <div class="bg-green-600 text-white text-center py-2 font-medium text-sm">
      IN PROGRESS
    </div>

    <!-- Timeline -->
    <div class="relative px-6 py-8">
      <!-- Vertical Line -->
      <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300"></div>

      <!-- Timeline Items -->
      <div class="space-y-6 pl-12">
        <!-- Timeline Item -->
        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force Direct <span class="text-gray-500 font-normal">Aug 30, 2018</span></div>
            <p class="text-sm mt-1">Your shipment has been despatched from our warehouse Shipping Force Direct office</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Aug 29, 2018</span></div>
            <p class="text-sm mt-1">Your full shipment has been checked into our warehouse for processing.</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Aug 25, 2018</span></div>
            <p class="text-sm mt-1">Your shipment is due to be collected today between 8am - 5pm. We are unable to provide a specific time for this pickup. Please contact us after 5pm if the driver has not arrived as scheduled</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Aug 25, 2018</span></div>
            <p class="text-sm mt-1">A driver has been allocated to collect your items between 9am - 5pm on 25/08/2018.</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Aug 24, 2018</span></div>
            <p class="text-sm mt-1">Your shipment is due to be collected on 25/08/2018 between 8am - 5pm. We are unable to provide a specific time for this pickup. Please contact us after 5pm on 25/08/2018 if the driver has not arrived as scheduled</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Jul 31, 2018</span></div>
            <p class="text-sm mt-1">Your empty boxes have been sent via DPD.</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-7 top-1.5 w-4 h-4 rounded-full bg-green-500 border-2 border-white flex items-center justify-center text-white text-xs font-bold">✔</div>
          <div class="bg-gray-50 border p-4 rounded-sm">
            <div class="text-sm font-semibold">Shipping Force <span class="text-gray-500 font-normal">Jul 29, 2018</span></div>
            <p class="text-sm mt-1">Thank you for your order. We will update you as the order progresses.</p>
          </div>
        </div>

      </div>
    </div>
  </div>

</body>
</html>
