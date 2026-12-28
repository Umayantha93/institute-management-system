import { Head } from '@inertiajs/react';

export default function Team({
    members,
}: {
    members: {
        name: string;
        email: string;
        role: string;
        title: string | null;
    }[];
}) {
    return (
        <>
            <Head title="Team" />
            <h1 className="mb-6 text-2xl font-semibold">Team</h1>
            <div className="space-y-3">
                {members.map((member) => (
                    <div
                        key={member.email}
                        className="rounded-2xl border border-slate-200 bg-white p-4"
                    >
                        <div className="font-medium">{member.name}</div>
                        <div className="text-sm text-slate-500">
                            {member.email} · {member.title ?? member.role}
                        </div>
                    </div>
                ))}
            </div>
        </>
    );
}
