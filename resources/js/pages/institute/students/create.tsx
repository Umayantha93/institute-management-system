import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';

type ClassOption = {
    id: number;
    name: string;
    mode: string;
    fee: string;
    fee_cents: number;
};

export default function CreateStudent({
    classes,
    nextAdmission,
}: {
    classes: ClassOption[];
    nextAdmission: string;
}) {
    const form = useForm({
        full_name: '',
        admission_no: nextAdmission,
        grade: 'Grade 10',
        parent_name: '',
        parent_mobile: '',
        parent_locale: 'Sinhala',
        parent_relationship: 'Mother',
        class_ids: [] as number[],
    });

    const selected = classes.filter((item) =>
        form.data.class_ids.includes(item.id),
    );
    const monthly = selected.reduce((sum, item) => sum + item.fee_cents, 0);

    function toggleClass(id: number) {
        form.setData(
            'class_ids',
            form.data.class_ids.includes(id)
                ? form.data.class_ids.filter((value) => value !== id)
                : [...form.data.class_ids, id],
        );
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post('/students');
    }

    return (
        <>
            <Head title="Add student" />
            <form onSubmit={submit}>
                <div className="mb-6 flex items-start justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold">Add student</h1>
                        <p className="text-sm text-slate-500">
                            Register a student and assign their classes. Parent
                            name and mobile are required for payment notices.
                        </p>
                    </div>
                    <div className="flex gap-2">
                        <Link
                            href="/students"
                            className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"
                        >
                            Cancel
                        </Link>
                        <button
                            className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium whitespace-nowrap text-white"
                            disabled={form.processing}
                        >
                            Save & issue cards
                        </button>
                    </div>
                </div>
                <div className="grid gap-4 lg:grid-cols-[1.4fr_0.8fr]">
                    <div className="space-y-4">
                        <section className="rounded-2xl border border-slate-200 bg-white p-5">
                            <h2 className="mb-4 font-semibold">
                                Student details
                            </h2>
                            <div className="grid gap-4 md:grid-cols-2">
                                <label className="text-sm md:col-span-2">
                                    Full name *
                                    <input
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.full_name}
                                        onChange={(e) =>
                                            form.setData(
                                                'full_name',
                                                e.target.value,
                                            )
                                        }
                                    />
                                    {form.errors.full_name && (
                                        <p className="mt-1 text-xs text-rose-600">
                                            {form.errors.full_name}
                                        </p>
                                    )}
                                </label>
                                <label className="text-sm">
                                    Admission number *
                                    <input
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.admission_no}
                                        onChange={(e) =>
                                            form.setData(
                                                'admission_no',
                                                e.target.value,
                                            )
                                        }
                                    />
                                </label>
                                <label className="text-sm">
                                    Grade *
                                    <select
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.grade}
                                        onChange={(e) =>
                                            form.setData(
                                                'grade',
                                                e.target.value,
                                            )
                                        }
                                    >
                                        {[
                                            'Grade 7',
                                            'Grade 9',
                                            'Grade 10',
                                            'Grade 11',
                                            'A/L',
                                        ].map((grade) => (
                                            <option key={grade}>{grade}</option>
                                        ))}
                                    </select>
                                </label>
                            </div>
                        </section>
                        <section className="rounded-2xl border border-slate-200 bg-white p-5">
                            <h2 className="mb-1 font-semibold">
                                Parent / guardian details
                            </h2>
                            <p className="mb-4 text-sm text-slate-500">
                                Required. After a payment is posted, the system
                                prepares an SMS and WhatsApp link for this
                                mobile number.
                            </p>
                            <div className="grid gap-4 md:grid-cols-2">
                                <label className="text-sm">
                                    Parent name *
                                    <input
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.parent_name}
                                        onChange={(e) =>
                                            form.setData(
                                                'parent_name',
                                                e.target.value,
                                            )
                                        }
                                    />
                                    {form.errors.parent_name && (
                                        <p className="mt-1 text-xs text-rose-600">
                                            {form.errors.parent_name}
                                        </p>
                                    )}
                                </label>
                                <label className="text-sm">
                                    Mobile number *
                                    <input
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        placeholder="+94 77 555 0182"
                                        value={form.data.parent_mobile}
                                        onChange={(e) =>
                                            form.setData(
                                                'parent_mobile',
                                                e.target.value,
                                            )
                                        }
                                    />
                                    {form.errors.parent_mobile && (
                                        <p className="mt-1 text-xs text-rose-600">
                                            {form.errors.parent_mobile}
                                        </p>
                                    )}
                                </label>
                                <label className="text-sm">
                                    Preferred language *
                                    <select
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.parent_locale}
                                        onChange={(e) =>
                                            form.setData(
                                                'parent_locale',
                                                e.target.value,
                                            )
                                        }
                                    >
                                        <option>Sinhala</option>
                                        <option>Tamil</option>
                                        <option>English</option>
                                    </select>
                                </label>
                                <label className="text-sm">
                                    Relationship *
                                    <select
                                        className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                        value={form.data.parent_relationship}
                                        onChange={(e) =>
                                            form.setData(
                                                'parent_relationship',
                                                e.target.value,
                                            )
                                        }
                                    >
                                        <option>Mother</option>
                                        <option>Father</option>
                                        <option>Guardian</option>
                                        <option>Self</option>
                                    </select>
                                </label>
                            </div>
                        </section>
                        <section className="rounded-2xl border border-slate-200 bg-white p-5">
                            <h2 className="mb-4 font-semibold">
                                Class enrolment
                            </h2>
                            {form.errors.class_ids && (
                                <p className="mb-2 text-xs text-rose-600">
                                    {form.errors.class_ids}
                                </p>
                            )}
                            <div className="space-y-2">
                                {classes.map((item) => (
                                    <label
                                        key={item.id}
                                        className="flex items-center justify-between rounded-xl border border-slate-200 px-3 py-3 text-sm"
                                    >
                                        <span>
                                            <input
                                                type="checkbox"
                                                className="mr-2"
                                                checked={form.data.class_ids.includes(
                                                    item.id,
                                                )}
                                                onChange={() =>
                                                    toggleClass(item.id)
                                                }
                                            />
                                            {item.name} · {item.mode}
                                        </span>
                                        <span>{item.fee}</span>
                                    </label>
                                ))}
                            </div>
                        </section>
                    </div>
                    <aside className="space-y-4">
                        <div className="rounded-2xl border border-slate-200 bg-white p-5">
                            <h2 className="font-semibold">Class cards</h2>
                            <p className="mt-1 text-sm text-slate-500">
                                {selected.length} cards ready to issue after
                                save.
                            </p>
                            <div className="mt-4 space-y-3">
                                {selected.map((item) => (
                                    <div
                                        key={item.id}
                                        className="rounded-xl bg-gradient-to-br from-violet-100 to-blue-100 p-4"
                                    >
                                        <div className="text-xs text-slate-500">
                                            Apex Institute
                                        </div>
                                        <div className="font-semibold">
                                            {form.data.full_name ||
                                                'Student name'}
                                        </div>
                                        <div className="text-sm text-slate-600">
                                            {item.name} · {item.mode}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                        <div className="rounded-2xl border border-slate-200 bg-white p-5">
                            <div className="text-sm text-slate-500">
                                Monthly total
                            </div>
                            <div className="text-2xl font-semibold">
                                LKR {(monthly / 100).toLocaleString()}
                            </div>
                        </div>
                    </aside>
                </div>
            </form>
        </>
    );
}
