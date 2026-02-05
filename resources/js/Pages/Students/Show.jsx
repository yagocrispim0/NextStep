import MainLayout from '@/Layouts/MainLayout';
import { Head, Link } from '@inertiajs/react';

export default function Show({ student }) {
    return (
        <MainLayout>
            <Head title={`Student: ${student.name}`} />

            <div className="max-w-4xl mx-auto">
                {/* Student Header */}
                <div className="bg-white p-6 rounded-lg shadow-sm border border-slate-200 mb-6 flex justify-between items-start">
                    <div>
                        <h1 className="text-3xl font-bold text-slate-900">{student.name}</h1>
                        <p className="text-slate-500">{student.email}</p>
                        <div className="mt-2 inline-block px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-semibold">
                            Level: {student.level}
                        </div>
                    </div>
                    <button className="bg-purple-800 text-white px-4 py-2 rounded-md hover:bg-purple-900 transition">
                        Add New Meeting
                    </button>
                </div>

                {/* Meetings Timeline */}
                <div className="space-y-4">
                    <h2 className="text-xl font-semibold text-slate-800">Meetings History</h2>
                    
                    {student.meetings.length > 0 ? (
                        student.meetings.map((meeting) => (
                            <div key={meeting.id} className="bg-white p-5 rounded-lg shadow-sm border border-slate-200">
                                <div className="flex justify-between items-center mb-3">
                                    <span className="font-medium text-slate-700">
                                        {new Date(meeting.date).toLocaleDateString()}
                                    </span>
                                    <span className="text-sm bg-slate-100 px-2 py-1 rounded text-slate-600">
                                        {meeting.duration_minutes} min
                                    </span>
                                </div>
                                <p className="text-slate-600 whitespace-pre-line">
                                    {meeting.notes || 'No notes provided for this session.'}
                                </p>
                            </div>
                        ))
                    ) : (
                        <div className="text-center py-10 bg-slate-100 rounded-lg border border-dashed border-slate-300">
                            <p className="text-slate-500">No meetings recorded yet.</p>
                        </div>
                    )}
                </div>
            </div>
        </MainLayout>
    );
}