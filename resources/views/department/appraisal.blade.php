@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div>
            <div class="mb-6"><a href="{{ route('faculty.dashboard') }}"
                    class="flex items-center text-blue-600 hover:text-blue-700 font-medium"><svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-chevron-right h-5 w-5 rotate-180 mr-2">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>Back to Dashboard</a></div>
            <div class="mb-8">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-xl mr-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-file-text h-8 w-8 text-green-600">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                            <path d="M10 9H8"></path>
                            <path d="M16 13H8"></path>
                            <path d="M16 17H8"></path>
                        </svg></div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Appraisal System</h1>
                        <p class="text-gray-600">Fill out your comprehensive faculty appraisal form with all required
                            sections</p>
                    </div>
                </div>
            </div>
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
  <h1 class="text-2xl font-bold text-gray-900 mb-2">Annual Faculty Appraisal Form</h1>
  <p class="text-gray-600">Complete all sections to submit your appraisal for review</p>
  <div class="mt-6">
    <div class="flex items-center justify-between mb-2">
      <span id="section-label" class="text-sm font-medium text-gray-700">Section 1 of 5</span>
      <span id="progress-label" class="text-sm font-medium text-gray-700">20% Complete</span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-2">
      <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 20%;"></div>
    </div>
  </div>
</div>

<!-- Tabs -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
  <div class="flex space-x-2 overflow-x-auto">
    <button data-target="teaching" class="tab-btn flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-600 text-white">Teaching Evaluation</button>
    <button data-target="feedback" class="tab-btn flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">Student Feedback</button>
    <button data-target="research" class="tab-btn flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">Research & Development</button>
    <button data-target="admin" class="tab-btn flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">Administrative Responsibilities</button>
    <button data-target="review" class="tab-btn flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">Review & Submit</button>
  </div>
</div>

                {{-- Teaching Evaluation  --}}

                <div id="teaching" class="tab-section bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Teaching Evaluation</h2>
                    <div class="space-y-8">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-book-open h-6 w-6 text-blue-600 mr-2">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Teaching Evaluation</h3>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-info h-5 w-5 text-blue-600 mr-2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                                <p class="text-sm text-blue-800">Courses are automatically loaded from the CRM system based
                                    on your teaching assignments for the current academic year.</p>
                            </div>
                        </div>
                        <div class="space-y-8">
                            <div class="border border-gray-200 rounded-lg p-6">
                                <div class="mb-6">
                                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Course 1: Introduction to Computer
                                        Science</h4>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600"><span><strong>Course
                                                Code:</strong> CS-101</span><span><strong>Semester:</strong> Fall
                                            2024</span></div>
                                </div>
                                <div class="mb-8">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section A: Quality of Teaching</h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Supervisor Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grasp over Subject Matter</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fostering Critical Thinking</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Approachability for Students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Effective Communication</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Punctuality (Coordinator report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        No. of classes scheduled vs. taken (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 08:00am-09:30am (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 6:30pm to 9:00pm (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled on Saturday (apart from regular Saturday classes
                                                        in some schools) (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any new (as defined in incentive framework) course taught (report
                                                        attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Co-designed &amp; taught course (as defined in incentive framework)
                                                        (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any course co-taught with international faculty</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section A)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        75</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section B: Examination &amp;
                                        Assessment</h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        HOD Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fairness in distribution of grades</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grading submitted on time (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Timely Feedback to students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section B)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        25</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="border border-gray-200 rounded-lg p-6">
                                <div class="mb-6">
                                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Course 2: Data Structures and
                                        Algorithms</h4>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600"><span><strong>Course
                                                Code:</strong> CS-201</span><span><strong>Semester:</strong> Fall
                                            2024</span></div>
                                </div>
                                <div class="mb-8">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section A: Quality of Teaching
                                    </h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Supervisor Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grasp over Subject Matter</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fostering Critical Thinking</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Approachability for Students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Effective Communication</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Punctuality (Coordinator report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        No. of classes scheduled vs. taken (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 08:00am-09:30am (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 6:30pm to 9:00pm (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled on Saturday (apart from regular Saturday classes
                                                        in some schools) (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any new (as defined in incentive framework) course taught (report
                                                        attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Co-designed &amp; taught course (as defined in incentive framework)
                                                        (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any course co-taught with international faculty</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section A)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        75</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section B: Examination &amp;
                                        Assessment</h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        HOD Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fairness in distribution of grades</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grading submitted on time (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Timely Feedback to students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section B)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        25</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="border border-gray-200 rounded-lg p-6">
                                <div class="mb-6">
                                    <h4 class="text-xl font-semibold text-gray-900 mb-2">Course 3: Database Management
                                        Systems</h4>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600"><span><strong>Course
                                                Code:</strong> CS-301</span><span><strong>Semester:</strong> Spring
                                            2024</span></div>
                                </div>
                                <div class="mb-8">
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section A: Quality of Teaching
                                    </h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Supervisor Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grasp over Subject Matter</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fostering Critical Thinking</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Approachability for Students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Effective Communication</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Punctuality (Coordinator report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        No. of classes scheduled vs. taken (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 08:00am-09:30am (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled between 6:30pm to 9:00pm (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Class/Lab scheduled on Saturday (apart from regular Saturday classes
                                                        in some schools) (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any new (as defined in incentive framework) course taught (report
                                                        attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Co-designed &amp; taught course (as defined in incentive framework)
                                                        (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Any course co-taught with international faculty</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section A)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        75</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="text-lg font-semibold text-gray-900 mb-4">Section B: Examination &amp;
                                        Assessment</h5>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full border border-gray-300">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Criteria</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Weightage</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                        Self Assessment</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        HOD Assessment</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Fairness in distribution of grades</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Grading submitted on time (report attached)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        5</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="5"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                                <tr class="hover:bg-gray-50">
                                                    <td
                                                        class="px-4 py-3 text-sm font-medium text-gray-900 border-r border-gray-300">
                                                        Timely Feedback to students</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-500 border-r border-gray-300">
                                                        10</td>
                                                    <td class="px-4 py-3 text-center border-r border-gray-300"><input
                                                            type="number" min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                            value=""></td>
                                                    <td class="px-4 py-3 text-center"><input type="number"
                                                            min="0" max="10"
                                                            class="w-20 px-2 py-1 text-center border border-gray-300 rounded bg-gray-100"
                                                            placeholder="N/A" disabled="" value=""></td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-gray-50">
                                                <tr class="font-medium">
                                                    <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                        Total (Section B)</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        25</td>
                                                    <td
                                                        class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                        0</td>
                                                    <td class="px-4 py-3 text-center text-sm text-gray-900">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h4 class="font-medium text-blue-900 mb-2">Important Note:</h4>
                            <p class="text-sm text-blue-800">This form will be filled for each course taught. Average will
                                be counted for final tabulation. 20 percent variance in self-evaluation and Supervisor
                                evaluation will be acceptable. If the difference is more than 20 percent, matter will be
                                decided by the boss of the supervisor.</p>
                        </div>
                    </div>
                </div>

                {{-- Student Feedback  --}}
                <div id="feedback" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Student Feedback</h2>
                    <div class="space-y-8">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-users h-6 w-6 text-blue-600 mr-2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-blue-900">Student Feedback Summary</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-600">83</p>
                                    <p class="text-sm text-blue-700">Total Responses</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-600">4.1</p>
                                    <p class="text-sm text-blue-700">Average Rating</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-600">85%</p>
                                    <p class="text-sm text-blue-700">Would Take Another Course</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-semibold text-gray-900">Introduction to Computer Science</h3>
                                <div class="flex items-center space-x-4"><span class="text-sm text-gray-600">45
                                        responses</span>
                                    <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-gray-300">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><span class="ml-2 text-sm font-medium text-gray-700">4.2/5.0</span></div>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Evaluation Criteria</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Average Rating</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Weightage</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Weighted Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Provides
                                                self-explanatory lesson plan</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.1</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">2.05</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Is
                                                punctual</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.5</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.75</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">3.38</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Was
                                                prepared for each lecture</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.3</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">8.60</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Knowledge
                                                of the subject</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.6</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">9.20</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Effectively engages students</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.9</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                3</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">11.70</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Effectively communicates subject matter</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.2</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">8.40</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Maintains
                                                conducive environment</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.75</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">3.00</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Each
                                                lecture provides valuable learning</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.1</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">6.15</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Answers
                                                questions appropriately</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.40</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Returns
                                                graded work within specified time</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.8</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">1.90</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Course
                                                material is easily available</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.00</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Available
                                                during specified office hours</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.2</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.20</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Integrates theoretical concepts with practical applications</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.3</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                3</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">12.90</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Fair in
                                                students' evaluation</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.1</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.10</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr class="font-medium">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Total
                                                Weighted Score</td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                -</td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                20</td>
                                            <td class="px-4 py-3 text-center text-sm font-bold text-gray-900">84.0%</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center justify-between"><span
                                        class="font-medium text-gray-900">Would students like to take another course with
                                        you?</span>
                                    <div class="flex items-center space-x-4"><span
                                            class="text-green-600 font-medium">87% Yes</span><span
                                            class="text-red-600 font-medium">13% No</span></div>
                                </div>
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 87%;"></div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <h4 class="font-medium text-gray-900 mb-3">Student Comments</h4>
                                <div class="space-y-2">
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-700 italic">"Excellent teacher, very knowledgeable"
                                        </p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-700 italic">"Could improve on returning assignments
                                            faster"</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-700 italic">"Great at explaining complex concepts"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-semibold text-gray-900">Data Structures and Algorithms</h3>
                                <div class="flex items-center space-x-4"><span class="text-sm text-gray-600">38
                                        responses</span>
                                    <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-star h-4 w-4 text-gray-300">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg><span class="ml-2 text-sm font-medium text-gray-700">4/5.0</span></div>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th
                                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Evaluation Criteria</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Average Rating</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                                Weightage</th>
                                            <th
                                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Weighted Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Provides
                                                self-explanatory lesson plan</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.9</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">1.95</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Is
                                                punctual</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.2</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.75</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">3.15</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Was
                                                prepared for each lecture</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.1</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">8.20</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Knowledge
                                                of the subject</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">8.80</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Effectively engages students</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.7</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                3</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">11.10</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Effectively communicates subject matter</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.8</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                2</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">7.60</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Maintains
                                                conducive environment</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.9</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.75</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">2.92</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Each
                                                lecture provides valuable learning</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">6.00</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Answers
                                                questions appropriately</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.1</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.10</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Returns
                                                graded work within specified time</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.6</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                0.5</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">1.80</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Course
                                                material is easily available</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.8</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">3.80</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Available
                                                during specified office hours</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">4.00</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">
                                                Integrates theoretical concepts with practical applications</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">4.2</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                3</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">12.60</td>
                                        </tr>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Fair in
                                                students' evaluation</td>
                                            <td class="px-4 py-3 text-center border-r border-gray-300">
                                                <div class="flex items-center justify-center"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-yellow-400 fill-current">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-star h-4 w-4 text-gray-300">
                                                        <polygon
                                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                                        </polygon>
                                                    </svg><span class="ml-2 text-sm font-medium text-gray-700">3.9</span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-600 border-r border-gray-300">
                                                1</td>
                                            <td class="px-4 py-3 text-center text-sm font-medium text-gray-900">3.90</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr class="font-medium">
                                            <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Total
                                                Weighted Score</td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                -</td>
                                            <td
                                                class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                                20</td>
                                            <td class="px-4 py-3 text-center text-sm font-bold text-gray-900">79.9%</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center justify-between"><span
                                        class="font-medium text-gray-900">Would students like to take another course with
                                        you?</span>
                                    <div class="flex items-center space-x-4"><span
                                            class="text-green-600 font-medium">82% Yes</span><span
                                            class="text-red-600 font-medium">18% No</span></div>
                                </div>
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 82%;"></div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <h4 class="font-medium text-gray-900 mb-3">Student Comments</h4>
                                <div class="space-y-2">
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-700 italic">"Challenging course but well taught"</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-700 italic">"More examples would be helpful"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-green-900 mb-4">Overall Student Feedback Score</h3>
                            <div class="text-center">
                                <p class="text-3xl font-bold text-green-600 mb-2">81.95%</p>
                                <p class="text-sm text-green-700">Based on weighted average across all courses</p>
                            </div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Note:</h4>
                            <p class="text-sm text-yellow-800">This evaluation is confidential and students are not
                                expected to sign or indicate their name on the evaluation form. The feedback shown here
                                represents anonymous student responses collected throughout the semester.</p>
                        </div>
                    </div>
                </div>

                {{-- Research & Development --}}
                <div id="research" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Research &amp; Development</h2>
                    <div class="space-y-8">
                        <div class="flex items-center mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-book-open h-6 w-6 text-blue-600 mr-2">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Research &amp; Development</h3>
                                <p class="text-sm text-gray-600 mt-1">Your research publications and achievements approved
                                    through the incentive system</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-blue-600 mr-2">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-blue-700">Total Submissions</p>
                                        <p class="text-xl font-bold text-blue-600">4</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-check-circle h-5 w-5 text-green-600 mr-2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <path d="m9 11 3 3L22 4"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-green-700">Approved</p>
                                        <p class="text-xl font-bold text-green-600">2</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-clock h-5 w-5 text-yellow-600 mr-2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-yellow-700">Pending</p>
                                        <p class="text-xl font-bold text-yellow-600">1</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-award h-5 w-5 text-purple-600 mr-2">
                                        <circle cx="12" cy="8" r="6"></circle>
                                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                    </svg>
                                    <div>
                                        <p class="text-sm text-purple-700">Total Points</p>
                                        <p class="text-xl font-bold text-purple-600">20</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h4 class="text-lg font-semibold text-gray-900">Research Publications &amp; Achievements
                                </h4>
                                <p class="text-sm text-gray-600 mt-1">All research items submitted and processed through
                                    the incentive framework</p>
                            </div>
                            <div class="divide-y divide-gray-200">
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-2"><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">Research
                                                    Journal</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mr-2">W
                                                    Category</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">First
                                                    Author</span></div>
                                            <h4 class="text-lg font-medium text-gray-900 mb-2">Machine Learning
                                                Applications in Education</h4>
                                            <p class="text-sm text-gray-600 mb-3">IEEE Transactions on Education, Vol. 65,
                                                No. 2, 2024</p>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                                                <div><span class="font-medium">Submitted:</span> 1/15/2024</div>
                                                <div><span class="font-medium">Approved:</span> 1/20/2024</div>
                                                <div><span class="font-medium">Points:</span> 20</div>
                                            </div>
                                            <div class="mt-3"><a href="https://example.com/paper.pdf"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="text-sm text-blue-600 hover:text-blue-800">View Supporting
                                                    Documents →</a></div>
                                        </div>
                                        <div class="ml-4 flex flex-col items-end"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mb-2"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                    <path d="m9 11 3 3L22 4"></path>
                                                </svg><span class="ml-1 capitalize">approved</span></span><span
                                                class="text-lg font-bold text-green-600">20 pts</span></div>
                                    </div>
                                </div>
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-2"><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">Research
                                                    Journal</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mr-2">X
                                                    Category</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Subsequent
                                                    Author</span></div>
                                            <h4 class="text-lg font-medium text-gray-900 mb-2">Data Structures in Modern
                                                Computing</h4>
                                            <p class="text-sm text-gray-600 mb-3">Journal of Computer Science, Vol. 12,
                                                2024</p>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                                                <div><span class="font-medium">Submitted:</span> 2/10/2024</div>
                                                <div><span class="font-medium">Approved:</span> 2/15/2024</div>
                                                <div><span class="font-medium">Points:</span> 10</div>
                                            </div>
                                            <div class="mt-3"><a href="https://example.com/paper2.pdf"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="text-sm text-blue-600 hover:text-blue-800">View Supporting
                                                    Documents →</a></div>
                                        </div>
                                        <div class="ml-4 flex flex-col items-end"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mb-2"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                    <path d="m9 11 3 3L22 4"></path>
                                                </svg><span class="ml-1 capitalize">approved</span></span><span
                                                class="text-lg font-bold text-green-600">10 pts</span></div>
                                    </div>
                                </div>
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-2"><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">Book
                                                    Publication</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Sole
                                                    Author</span></div>
                                            <h4 class="text-lg font-medium text-gray-900 mb-2">Advanced Algorithms and
                                                Data Structures</h4>
                                            <p class="text-sm text-gray-600 mb-3">Springer International Publishing, 2024
                                            </p>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                                                <div><span class="font-medium">Submitted:</span> 3/1/2024</div>
                                                <div><span class="font-medium">Points:</span> 150</div>
                                            </div>
                                            <div class="mt-3"><a href="https://example.com/book.pdf" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="text-sm text-blue-600 hover:text-blue-800">View Supporting
                                                    Documents →</a></div>
                                        </div>
                                        <div class="ml-4 flex flex-col items-end"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mb-2"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-clock h-4 w-4 text-yellow-600">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12 6 12 12 16 14"></polyline>
                                                </svg><span class="ml-1 capitalize">pending</span></span></div>
                                    </div>
                                </div>
                                <div class="p-6 hover:bg-gray-50">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-2"><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2">Exhibition/Display</span><span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mr-2">W
                                                    Category</span></div>
                                            <h4 class="text-lg font-medium text-gray-900 mb-2">Digital Art in Modern
                                                Society</h4>
                                            <p class="text-sm text-gray-600 mb-3">International Digital Arts Festival,
                                                Paris 2024</p>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                                                <div><span class="font-medium">Submitted:</span> 1/25/2024</div>
                                                <div><span class="font-medium">Rejected:</span> 2/1/2024</div>
                                                <div><span class="font-medium">Points:</span> 0</div>
                                            </div>
                                            <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                                <p class="text-sm text-red-800"><span class="font-medium">Rejection
                                                        Reason:</span> Insufficient documentation provided</p>
                                            </div>
                                        </div>
                                        <div class="ml-4 flex flex-col items-end"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mb-2"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-alert-triangle h-4 w-4 text-red-600">
                                                    <path
                                                        d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z">
                                                    </path>
                                                    <path d="M12 9v4"></path>
                                                    <path d="M12 17h.01"></path>
                                                </svg><span class="ml-1 capitalize">rejected</span></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-award h-6 w-6 text-blue-600 mr-2">
                                    <circle cx="12" cy="8" r="6"></circle>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-blue-900">Research Score Summary</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">30</p>
                                    <p class="text-sm text-blue-700">Raw Score</p>
                                </div>
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">20</p>
                                    <p class="text-sm text-blue-700">Capped Score (Max 20)</p>
                                </div>
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">2</p>
                                    <p class="text-sm text-blue-700">Approved Publications</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-2">Note:</h4>
                            <div class="text-sm text-gray-700 space-y-1">
                                <p>• Research publications are automatically populated from your approved incentive
                                    applications</p>
                                <p>• To add new research, submit through the Incentive Framework section</p>
                                <p>• Only approved research items contribute to your appraisal score</p>
                                <p>• Maximum research score is capped at 20 points for appraisal purposes</p>
                                <p>• Contact QA office if you notice any discrepancies in your research record</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Administrative Responsibilities --}}
                <div id="admin" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Administrative Responsibilities</h2>
                    <div class="space-y-8">
                        <div class="flex items-center mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-settings h-6 w-6 text-blue-600 mr-2">
                                <path
                                    d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z">
                                </path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Administrative Responsibilities - Faculty
                                </h3>
                                <p class="text-sm text-gray-600 mt-1">Evaluate your administrative contributions and
                                    responsibilities</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                            Area of Responsibilities</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                            Weightage</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                            Self Assessment</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                            HoD Assessment</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-300">
                                            Evidence/Comments</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Upload File</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Participating
                                            as guest speaker in non-BNU events</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">8
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="8"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="8"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Led any inter
                                            Department/ BNU-wide Initiatives</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Participated
                                            as faculty/supervisor/administrator in any interdepartmental/BNU wide
                                            initiatives</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">2
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="2"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="2"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Successful
                                            fundraising for BNU (Amount/In kind)</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">7
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="7"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="7"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Received any
                                            formal Certification (National/International)</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Any
                                            workshop/executive training conducted at BNU</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">8
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="8"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="8"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Formal role
                                            in industry partnerships</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Tangible role
                                            in student placements</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Tangible role
                                            in admissions campaign admission procedure</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-sm text-gray-900 border-r border-gray-300">Other
                                            achievements or contributions not listed above</td>
                                        <td class="px-4 py-4 text-center text-sm text-gray-500 border-r border-gray-300">5
                                        </td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                value=""></td>
                                        <td class="px-4 py-4 text-center border-r border-gray-300"><input type="number"
                                                min="0" max="5"
                                                class="w-20 px-2 py-1 text-center border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="N/A" disabled="" value=""></td>
                                        <td class="px-4 py-4 border-r border-gray-300">
                                            <textarea rows="2"
                                                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Add evidence or comments"></textarea>
                                        </td>
                                        <td class="px-4 py-4 text-center">
                                            <div class="flex flex-col items-center space-y-2"><label
                                                    class="cursor-pointer"><input type="file"
                                                        accept=".pdf,.jpeg,.jpg" class="hidden">
                                                    <div
                                                        class="flex items-center justify-center w-8 h-8 bg-blue-100 hover:bg-blue-200 rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="lucide lucide-upload h-4 w-4 text-blue-600">
                                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                            <polyline points="17 8 12 3 7 8"></polyline>
                                                            <line x1="12" x2="12" y1="3"
                                                                y2="15"></line>
                                                        </svg>
                                                    </div>
                                                </label><span class="text-xs text-gray-500">PDF/JPEG<br>Max 2MB</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="bg-gray-50">
                                    <tr class="font-medium">
                                        <td class="px-4 py-3 text-sm text-gray-900 border-r border-gray-300">Total Score
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">
                                            55</td>
                                        <td
                                            class="px-4 py-3 text-center text-sm font-bold text-gray-900 border-r border-gray-300">
                                            0</td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">-
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-900 border-r border-gray-300">-
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-900">-</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-award h-6 w-6 text-blue-600 mr-2">
                                    <circle cx="12" cy="8" r="6"></circle>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-blue-900">Administrative Score Summary</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">0</p>
                                    <p class="text-sm text-blue-700">Current Score</p>
                                </div>
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">55</p>
                                    <p class="text-sm text-blue-700">Maximum Possible</p>
                                </div>
                                <div class="text-center p-4 bg-white rounded-lg">
                                    <p class="text-2xl font-bold text-blue-600">0%</p>
                                    <p class="text-sm text-blue-700">Achievement Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">File Upload Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Only PDF and JPEG files are accepted</p>
                                <p>• Maximum file size is 2MB per file</p>
                                <p>• Upload supporting documents for each responsibility where applicable</p>
                                <p>• Files should clearly demonstrate your contribution or achievement</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <h4 class="font-medium text-gray-900 mb-2">Important Notes:</h4>
                            <div class="text-sm text-gray-700 space-y-1">
                                <p>• 20% variance in self-evaluation and supervisor evaluation will be acceptable</p>
                                <p>• If difference is more than 20%, matter will be decided by the boss of the supervisor
                                </p>
                                <p>• Attach relevant reports and documentation where indicated</p>
                                <p>• For fundraising activities, specify amount or describe in-kind contributions</p>
                                <p>• Provide evidence for certifications, partnerships, and significant achievements</p>
                                <p>• Use "Other achievements" section for contributions not covered in standard categories
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Review & Submit --}}
                <div id="review" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Review &amp; Submit</h2>
                    <div class="space-y-8">
                        <div class="text-center">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Appraisal Review &amp; Final Submission</h2>
                            <p class="text-gray-600">Review all sections and submit your complete appraisal for evaluation
                            </p>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Faculty Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Name</p>
                                    <p class="font-medium">Dr. Muhammad Ali</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Designation</p>
                                    <p class="font-medium">Assistant Professor</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Department/School</p>
                                    <p class="font-medium">Computer Science</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Date of Joining</p>
                                    <p class="font-medium">2020-08-15</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-award h-6 w-6 text-blue-600 mr-2">
                                    <circle cx="12" cy="8" r="6"></circle>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Score Breakdown</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Section</th>
                                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-500">Raw Score
                                            </th>
                                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-500">Weightage
                                                (%)</th>
                                            <th class="px-4 py-3 text-center text-sm font-medium text-gray-500">Weighted
                                                Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900">Teaching</td>
                                            <td class="px-4 py-3 text-center">78.5%</td>
                                            <td class="px-4 py-3 text-center">20%</td>
                                            <td class="px-4 py-3 text-center font-medium">15.7</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900">Student Feedback</td>
                                            <td class="px-4 py-3 text-center">82.3%</td>
                                            <td class="px-4 py-3 text-center">50%</td>
                                            <td class="px-4 py-3 text-center font-medium">41.1</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900">Research &amp; Development
                                            </td>
                                            <td class="px-4 py-3 text-center">15</td>
                                            <td class="px-4 py-3 text-center">20%</td>
                                            <td class="px-4 py-3 text-center font-medium">3.0</td>
                                        </tr>
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900">Administrative
                                                Responsibilities</td>
                                            <td class="px-4 py-3 text-center">42%</td>
                                            <td class="px-4 py-3 text-center">10%</td>
                                            <td class="px-4 py-3 text-center font-medium">4.2</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-gray-50">
                                        <tr class="font-semibold">
                                            <td class="px-4 py-3 text-gray-900">Total Score</td>
                                            <td class="px-4 py-3 text-center">-</td>
                                            <td class="px-4 py-3 text-center">100%</td>
                                            <td class="px-4 py-3 text-center text-lg">64.0</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
                            <div class="flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-check-circle h-8 w-8 mr-3 text-blue-600">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <path d="m9 11 3 3L22 4"></path>
                                </svg>
                                <h3 class="text-2xl font-bold text-blue-900">Current Appraisal Score</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <p class="text-sm text-blue-700 mb-1">Current Score</p>
                                    <p class="text-3xl font-bold text-blue-600">64.0%</p>
                                </div>
                                <div>
                                    <p class="text-sm text-blue-700 mb-1">Status</p>
                                    <p class="text-lg font-bold text-blue-600">Pending Review</p>
                                </div>
                            </div>
                            <p class="text-sm text-blue-800">Final score will be calculated after supervisor review and
                                negative marking assessment.</p>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <div class="flex items-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-file-text h-6 w-6 text-blue-600 mr-2">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-blue-900">Pre-Submission Checklist</h3>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">All teaching evaluations completed for each course
                                        taught</span></div>
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">Student feedback data reviewed and accurate</span>
                                </div>
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">Research publications and achievements documented
                                        with references</span></div>
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">Administrative responsibilities self-assessed
                                        accurately</span></div>
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">All supporting documents and evidence attached where
                                        required</span></div>
                                <div class="flex items-center"><input type="checkbox"
                                        class="h-4 w-4 text-blue-600 rounded mr-3"><span
                                        class="text-sm text-blue-800">Final scores reviewed and confirmed</span></div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Important Notice:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Once submitted, this appraisal cannot be modified without supervisor approval</p>
                                <p>• Your supervisor will review and add their assessments where applicable</p>
                                <p>• Final scores may differ based on supervisor evaluation and verification of evidence</p>
                                <p>• Any discrepancy of more than 20% between self and supervisor assessment will be
                                    escalated</p>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between"><button disabled=""
                            class="flex items-center px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-arrow-left h-4 w-4 mr-2">
                                <path d="m12 19-7-7 7-7"></path>
                                <path d="M19 12H5"></path>
                            </svg>Previous</button>
                        <div class="flex space-x-3"><button
                                class="flex items-center px-4 py-2 text-blue-600 bg-blue-100 rounded-lg hover:bg-blue-200 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-save h-4 w-4 mr-2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>Save Draft</button><button
                                class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Next<svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-arrow-right h-4 w-4 ml-2">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg></button></div>
                    </div>
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">Your progress is automatically saved as a draft. Remember to
                            submit your final appraisal before the deadline.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>


    
<script>
  const buttons = document.querySelectorAll('.tab-btn');
  const sections = document.querySelectorAll('.tab-section');
  const progressBar = document.getElementById('progress-bar');
  const progressLabel = document.getElementById('progress-label');
  const sectionLabel = document.getElementById('section-label');
  const totalSections = sections.length;

  buttons.forEach((btn, index) => {
    btn.addEventListener('click', () => {
      // Hide all sections
      sections.forEach(sec => sec.classList.add('hidden'));

      // Show clicked section
      const target = document.getElementById(btn.dataset.target);
      target.classList.remove('hidden');

      // Update active button styles
      buttons.forEach(b => b.classList.remove('bg-blue-600', 'text-white'));
      buttons.forEach(b => b.classList.add('bg-gray-100', 'text-gray-600'));
      btn.classList.add('bg-blue-600', 'text-white');
      btn.classList.remove('bg-gray-100', 'text-gray-600');

      // Update progress bar
      const progressPercent = ((index + 1) / totalSections) * 100;
      progressBar.style.width = progressPercent + "%";
      progressLabel.textContent = `${progressPercent}% Complete`;
      sectionLabel.textContent = `Section ${index + 1} of ${totalSections}`;
    });
  });
</script>

@endsection
