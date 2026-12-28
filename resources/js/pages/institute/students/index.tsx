import { Head, Link, router } from '@inertiajs/react';
import { FormEvent, useState } from 'react';

type Student = {
    id: number;
    full_name: string;
    admission_no: string;
    grade: string;
    parent_name: string;
    parent_mobile: string;
    classes: string[];
};

export default function StudentsIndex({
    students,
    q,
}: {
    students: Student[];
    q: string;
}) {
    const [query, setQuery] = useState(q);

    function search(event: FormEvent) {
        event.preventDefault();
        router.get('/students', { q: query }, { preserveState: true });
    }

    return (
        <>
            <Head title="Students" />
            <div className="mb-6 flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">Students</h1>
                    <p className="text-sm text-slate-500">
                        Search by student, admission number, parent name or
                        mobile.
                    </p>
                </div>
                <Link
                    href="/students/create"
                    className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                >
                    Add student
                </Link>
            </div>
            <form onSubmit={search} className="mb-4">
                <input
                    value={query}
                    onChange={(event) => setQuery(event.target.value)}
                    placeholder="Search students or parent phone"
                    className="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm"
                />
            </form>
            <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <table className="w-full text-left text-sm">
                    <thead className="bg-slate-50 text-slate-500">
                        <tr>
                            <th className="px-4 py-3 font-medium">Student</th>
                            <th className="px-4 py-3 font-medium">Parent</th>
                            <th className="px-4 py-3 font-medium">Mobile</th>
                            <th className="px-4 py-3 font-medium">Classes</th>
                        </tr>
                    </thead>
                    <tbody>
                        {students.map((student) => (
                            <tr
                                key={student.id}
                                className="border-t border-slate-100"
                            >
                                <td className="px-4 py-3">
                                    <Link
                                        href={`/students/${student.id}`}
                                        className="font-medium text-blue-700"
                                    >
                                        {student.full_name}
                                    </Link>
                                    <div className="text-xs text-slate-500">
                                        {student.admission_no} · {student.grade}
                                    </div>
                                </td>
                                <td className="px-4 py-3">
                                    {student.parent_name}
                                </td>
                                <td className="px-4 py-3">
                                    {student.parent_mobile}
                                </td>
                                <td className="px-4 py-3">
                                    {student.classes.join(', ')}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}
