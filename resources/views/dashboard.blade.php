<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-emerald-900 dark:text-emerald-400 leading-tight">
                {{ __('System Overview') }}
            </h2>
            <div class="text-sm text-emerald-600 font-medium bg-emerald-100 px-3 py-1 rounded-full">
                Active Pool: Batch IT2R10
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0a0a0a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="relative overflow-hidden bg-gradient-to-r from-emerald-600 to-teal-500 rounded-2xl shadow-xl p-8 text-white">
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-emerald-50 opacity-90 text-lg">Your Money Pool System is up to date. You have 3 pending contributions this week.</p>
                </div>
                <div class="absolute top-[-20px] right-[-20px] w-64 h-64 bg-white opacity-10 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-[#161615] p-6 rounded-xl shadow-sm border border-emerald-900/30">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Total Pool</span>
                    <span class="text-2xl font-black text-white mt-2">₱45,250.00</span>
                    <div class="mt-4 text-xs text-green-500 font-bold">↑ 12% from last month</div>
                </div>

                <div class="bg-[#161615] p-6 rounded-xl shadow-sm border border-emerald-900/30">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Your Share</span>
                    <p class="text-2xl font-black text-white mt-2">₱2,500.00</p>
                    <div class="w-full bg-gray-800 rounded-full h-1.5 mt-4">
                        <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 65%"></div>
                    </div>
                </div>

                <div class="bg-[#161615] p-6 rounded-xl shadow-sm border border-emerald-900/30">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Members</span>
                    <div class="flex -space-x-2 mt-3">
                        <img class="inline-block h-8 w-8 rounded-full ring-2 ring-[#161615]" src="{{ asset('images/avatars/1.jpg') }}" alt="">
                        <img class="inline-block h-8 w-8 rounded-full ring-2 ring-[#161615]" src="{{ asset('images/avatars/2.jpg') }}" alt="">
                        <div class="h-8 w-8 rounded-full bg-emerald-900/30 flex items-center justify-center text-[10px] font-bold text-emerald-400 ring-2 ring-[#161615]">+10</div>
                    </div>
                </div>

                <div class="bg-[#161615] p-6 rounded-xl shadow-sm border border-emerald-900/30">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Next Payout</span>
                    <p class="text-2xl font-black text-orange-500 mt-2">4 Days</p>
                    <p class="text-[10px] text-gray-500 mt-1">Scheduled: April 30, 2026</p>
                </div>
            </div>

            <div class="bg-[#161615] rounded-xl shadow-sm border border-emerald-900/30 overflow-hidden">
                <div class="p-6 border-b border-gray-800 flex justify-between items-center">
                    <h4 class="font-bold text-white">Recent Pool Activity</h4>
                    <button class="text-emerald-500 text-sm font-bold hover:underline">View All</button>
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-emerald-900/10 text-emerald-500">
                            <tr>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Member</th>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <tr>
                                <td class="px-6 py-4 font-medium text-white">Dwain Ortiz</td>
                                <td class="px-6 py-4"><span class="bg-green-900/30 text-green-400 px-2 py-1 rounded text-[10px] font-bold border border-green-800/50 uppercase">Completed</span></td>
                                <td class="px-6 py-4 font-bold text-white">₱500.00</td>
                                <td class="px-6 py-4 text-gray-400">2 hours ago</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 font-medium text-white">Kurt Reyes</td>
                                <td class="px-6 py-4"><span class="bg-orange-900/30 text-orange-400 px-2 py-1 rounded text-[10px] font-bold border border-orange-800/50 uppercase">Pending</span></td>
                                <td class="px-6 py-4 font-bold text-white">₱500.00</td>
                                <td class="px-6 py-4 text-gray-400">Yesterday</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>