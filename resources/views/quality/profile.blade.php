@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-xl mr-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user h-8 w-8 text-blue-600">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg></div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                        <p class="text-gray-600">Personal and professional information from CRM system</p>
                    </div>
                </div>
                <div class="flex space-x-3"><button
                        class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-square-pen h-4 w-4 mr-2">
                            <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                        </svg>Edit Profile</button></div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex space-x-2 overflow-x-auto">
    <button data-section="personal" 
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-600 text-white">
        Personal Information
    </button>
    <button data-section="contact" 
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Contact Details
    </button>
    <button data-section="academic" 
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Academic Background
    </button>
    <button data-section="professional" 
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Professional Details
    </button>
    <button data-section="performance" 
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Performance Summary
    </button>
</div>

            </div>
            <div id="personal" class="tab-section  bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <div class="flex items-center space-x-6">
                        <div class="relative"><img
                                src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                alt="Profile"
                                class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg"></div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Ms. Quality Assurance</h3>
                            <p class="text-lg text-gray-600">Quality Assurance Officer</p>
                            <p class="text-gray-500">Quality Assurance</p>
                            <p class="text-sm text-gray-400">Employee ID: BNU-2020-001</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Employee ID</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">BNU-2020-001</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">CNIC</label><input type="text"
                                disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="12345-6789012-3"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label><input
                                type="date" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="1985-03-15"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Gender</label><select
                                disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Marital Status</label><select
                                disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50">
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Nationality</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="Pakistani"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Religion</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="Islam"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Blood Group</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="B+"></div>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="font-medium text-blue-900 mb-3">Emergency Contact</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">Name</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="Sarah Ali"></div>
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">Relationship</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="Spouse"></div>
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">Phone</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="+92-300-1234567"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Details  --}}
            <div id="contact" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Official Email</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">hr@bnu.edu.pk</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Personal Email</label><input
                                type="email" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="mali.personal@gmail.com"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Primary Phone</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="+92-300-1234567"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Alternate Phone</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                value="+92-321-7654321"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h4 class="font-medium text-green-900 mb-3">Current Address</h4>
                            <div class="space-y-3">
                                <textarea disabled="" rows="2"
                                    class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-green-50"
                                    placeholder="Street address">House 123, Street 45, F-10/2</textarea>
                                <div class="grid grid-cols-2 gap-2"><input type="text" disabled=""
                                        class="px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-green-50"
                                        placeholder="City" value="Islamabad"><input type="text" disabled=""
                                        class="px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-green-50"
                                        placeholder="Postal Code" value="44000"></div>
                            </div>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <h4 class="font-medium text-purple-900 mb-3">Permanent Address</h4>
                            <div class="space-y-3">
                                <textarea disabled="" rows="2"
                                    class="w-full px-3 py-2 border border-purple-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-purple-50"
                                    placeholder="Street address">Village Chak 123, Tehsil ABC</textarea>
                                <div class="grid grid-cols-2 gap-2"><input type="text" disabled=""
                                        class="px-3 py-2 border border-purple-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-purple-50"
                                        placeholder="City" value="Lahore"><input type="text" disabled=""
                                        class="px-3 py-2 border border-purple-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-purple-50"
                                        placeholder="Postal Code" value="54000"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Academic Details  --}}
            <div id="academic" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h4 class="font-medium text-blue-900 mb-4">Highest Qualification</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">Degree</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="PhD Computer Science"></div>
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">University</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="University of Cambridge"></div>
                            <div><label class="block text-sm font-medium text-blue-800 mb-1">Year</label><input
                                    type="text" disabled=""
                                    class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                    value="2018"></div>
                        </div>
                        <div class="mt-4"><label
                                class="block text-sm font-medium text-blue-800 mb-1">Specialization</label><input
                                type="text" disabled=""
                                class="w-full px-3 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-blue-50"
                                value="Machine Learning and AI"></div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 mb-4">Previous Degrees</h4>
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Degree" value="MS Computer Science"><input type="text"
                                    disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="University" value="LUMS"><input type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Year" value="2014"></div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Degree" value="BS Computer Science"><input type="text"
                                    disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="University" value="FAST-NU"><input type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Year" value="2012"></div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 mb-4">Professional Certifications</h4>
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Certification Name" value="AWS Certified Solutions Architect"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Issuing Organization" value="Amazon"><input type="text"
                                    disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Year" value="2023"></div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Certification Name" value="Google Cloud Professional"><input
                                    type="text" disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Issuing Organization" value="Google"><input type="text"
                                    disabled=""
                                    class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-50"
                                    placeholder="Year" value="2022"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Professional details  --}}
            <div id="professional" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Employment Type</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">Full-time</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Contract Type</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">Permanent</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Probation Status</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">Confirmed</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Salary Grade</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">Grade 18</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Joining Date</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">8/15/2020</div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Confirmation Date</label>
                            <div class="px-3 py-2 bg-gray-50 border border-gray-300 rounded-md">2/15/2021</div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 mb-4">Current Teaching Load</h4>
                        <div class="space-y-3">
                            <div
                                class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Course Code</p>
                                    <p class="text-gray-900">CS-101</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Course Title</p>
                                    <p class="text-gray-900">Introduction to Computer Science</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Semester</p>
                                    <p class="text-gray-900">Fall 2024</p>
                                </div>
                            </div>
                            <div
                                class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Course Code</p>
                                    <p class="text-gray-900">CS-201</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Course Title</p>
                                    <p class="text-gray-900">Data Structures and Algorithms</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Semester</p>
                                    <p class="text-gray-900">Fall 2024</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900 mb-4">Previous Experience</h4>
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Organization</p>
                                    <p class="text-gray-900">Tech Solutions Ltd</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Position</p>
                                    <p class="text-gray-900">Senior Developer</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Duration</p>
                                    <p class="text-gray-900">2018-2020</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Organization</p>
                                    <p class="text-gray-900">Innovation Hub</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Position</p>
                                    <p class="text-gray-900">Research Associate</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Duration</p>
                                    <p class="text-gray-900">2016-2018</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Performance Summary --}}
            <div id="performance" class="tab-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-award h-8 w-8 text-blue-600 mx-auto mb-3">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                            <p class="text-2xl font-bold text-blue-600">85.2%</p>
                            <p class="text-sm text-blue-700">Current Appraisal Score</p>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-graduation-cap h-8 w-8 text-green-600 mx-auto mb-3">
                                <path
                                    d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                </path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg>
                            <p class="text-2xl font-bold text-green-600">A</p>
                            <p class="text-sm text-green-700">Last Appraisal Grade</p>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6 text-center"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-award h-8 w-8 text-purple-600 mx-auto mb-3">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                            <p class="text-2xl font-bold text-purple-600">PKR 230,000</p>
                            <p class="text-sm text-purple-700">Total Incentives Received</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-xl font-bold text-orange-600">8</p>
                            <p class="text-sm text-orange-700">Publications</p>
                        </div>
                        <div class="text-center p-4 bg-emerald-50 rounded-lg">
                            <p class="text-xl font-bold text-emerald-600">2</p>
                            <p class="text-sm text-emerald-700">Research Grants</p>
                        </div>
                        <div class="text-center p-4 bg-pink-50 rounded-lg">
                            <p class="text-xl font-bold text-pink-600">15</p>
                            <p class="text-sm text-pink-700">Students Supervised</p>
                        </div>
                        <div class="text-center p-4 bg-cyan-50 rounded-lg">
                            <p class="text-xl font-bold text-cyan-600">3</p>
                            <p class="text-sm text-cyan-700">Courses Designed</p>
                        </div>
                    </div>
                </div>
            </div>

            <div  class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="font-medium text-yellow-900 mb-2">Data Source:</h4>
                <p class="text-sm text-yellow-800">Profile information is automatically synchronized from the BNU CRM
                    system. Some fields may be read-only and require HR approval to modify.</p>
            </div>
        </div>
    </main>

 <script>
document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".tab-btn");
    const sections = document.querySelectorAll(".tab-section");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            // Hide all sections
            sections.forEach(sec => sec.classList.add("hidden"));

            // Reset all buttons
            buttons.forEach(b => {
                b.classList.remove("bg-blue-600", "text-white");
                b.classList.add("bg-gray-100", "text-gray-600");
            });

            // Show clicked section
            const target = btn.getAttribute("data-section");
            document.getElementById(target).classList.remove("hidden");

            // Highlight active button
            btn.classList.remove("bg-gray-100", "text-gray-600");
            btn.classList.add("bg-blue-600", "text-white");
        });
    });
});
</script>

    
@endsection
