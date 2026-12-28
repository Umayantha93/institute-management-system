import { Head } from '@inertiajs/react';

export default function TeacherClasses({
    classes,
}: {
    classes: {
        name: string;
        institute: string;
        room: string | null;
        students: number;
        fee: string;
    }[];
}) {
    return (
        <>
            <Head title="My classes" />
            <h1 className="mb-6 text-2xl font-semibold">My classes</h1>
            <div className="space-y-3">
                {classes.map((item) => (
                    <div
                        key={item.name + item.institute}
                        className="rounded-2xl border border-slate-200 bg-white p-4"
                    >
                        <div className="font-medium">{item.name}</div>
                        <div className="text-sm text-slate-500">
                            {item.institute} · {item.room} · {item.students}{' '}
                            students · {item.fee}
                        </div>
                    </div>
                ))}
            </div>
        </>
    );
}
