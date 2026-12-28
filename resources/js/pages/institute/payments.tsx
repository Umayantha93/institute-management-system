import { Head, Link, router, useForm } from '@inertiajs/react';
import { FormEvent, useMemo, useState } from 'react';

type Payment = {
    id: number;
    receipt_no: string;
    student: string;
    initials: string;
    class: string | null;
    amount: string;
    status: string;
    method: string;
    paid_at: string;
    fee_month: string | null;
    teacher_share: string;
    institute_share: string;
    teacher_pct: number;
    teacher_name: string | null;
    notice: {
        parent_name: string;
        parent_mobile: string;
        sms_body: string;
        whatsapp_url: string;
        sms_url: string;
    } | null;
};

type Outstanding = {
    id: number;
    student_id: number;
    student: string;
    parent_name: string;
    parent_mobile: string;
    class: string;
    balance_cents: number;
    balance: string;
    status: string;
};

export default function Payments({
    tab,
    month,
    payments,
    outstanding,
    selected,
}: {
    tab: string;
    month: string;
    payments: Payment[];
    outstanding: Outstanding[];
    selected: Payment | null;
    students: { id: number; full_name: string }[];
}) {
    const [open, setOpen] = useState(false);
    const form = useForm({
        student_id: outstanding[0]?.student_id ?? 0,
        method: 'cash',
        allocations: outstanding[0]
            ? [
                  {
                      charge_id: outstanding[0].id,
                      amount_cents: outstanding[0].balance_cents,
                  },
              ]
            : [],
    });

    const studentCharges = useMemo(
        () =>
            outstanding.filter(
                (row) => row.student_id === Number(form.data.student_id),
            ),
        [outstanding, form.data.student_id],
    );

    function chooseStudent(id: number) {
        const charges = outstanding.filter((row) => row.student_id === id);
        form.setData({
            student_id: id,
            method: form.data.method,
            allocations: charges.map((row) => ({
                charge_id: row.id,
                amount_cents: row.balance_cents,
            })),
        });
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post('/payments', { onSuccess: () => setOpen(false) });
    }

    return (
        <>
            <Head title="Payments" />
            <div className="mb-6 flex items-start justify-between">
                <div>
                    <h1 className="text-2xl font-semibold">Payments</h1>
                    <p className="text-sm text-slate-500">{month}</p>
                </div>
                <button
                    className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white"
                    onClick={() => setOpen(true)}
                >
                    Record payment
                </button>
            </div>
            <div className="mb-4 flex gap-4 text-sm">
                {['transactions', 'outstanding'].map((item) => (
                    <Link
                        key={item}
                        href={`/payments?tab=${item}`}
                        className={
                            tab === item
                                ? 'font-medium text-blue-700'
                                : 'text-slate-500'
                        }
                    >
                        {item === 'transactions'
                            ? 'Transactions'
                            : 'Outstanding'}
                    </Link>
                ))}
            </div>
            <div className="grid gap-4 lg:grid-cols-[1.1fr_0.9fr]">
                <div className="rounded-2xl border border-slate-200 bg-white">
                    {tab === 'outstanding'
                        ? outstanding.map((row) => (
                              <div
                                  key={row.id}
                                  className="flex items-center justify-between border-b border-slate-100 px-4 py-3 text-sm"
                              >
                                  <div>
                                      <div className="font-medium">
                                          {row.student}
                                      </div>
                                      <div className="text-xs text-slate-500">
                                          {row.class} · Parent {row.parent_name}{' '}
                                          · {row.parent_mobile}
                                      </div>
                                  </div>
                                  <div className="text-right">
                                      <div>{row.balance}</div>
                                      <div className="text-xs text-amber-600 capitalize">
                                          {row.status}
                                      </div>
                                  </div>
                              </div>
                          ))
                        : payments.map((payment) => (
                              <button
                                  key={payment.id}
                                  className={`flex w-full items-center justify-between border-b border-slate-100 px-4 py-3 text-left text-sm ${selected?.id === payment.id ? 'bg-blue-50' : ''}`}
                                  onClick={() =>
                                      router.get('/payments', {
                                          payment: payment.id,
                                      })
                                  }
                              >
                                  <div>
                                      <div className="font-medium">
                                          {payment.student}
                                      </div>
                                      <div className="text-xs text-slate-500">
                                          {payment.class}
                                      </div>
                                  </div>
                                  <div className="text-right">
                                      <div>{payment.amount}</div>
                                      <div className="text-xs text-emerald-600 capitalize">
                                          {payment.status}
                                      </div>
                                  </div>
                              </button>
                          ))}
                </div>
                {selected && (
                    <div className="rounded-2xl border border-slate-200 bg-white p-5">
                        <div className="text-sm text-slate-500">
                            #{selected.receipt_no}
                        </div>
                        <div className="mt-1 flex items-center gap-2">
                            <div className="text-3xl font-semibold">
                                {selected.amount}
                            </div>
                            <span className="rounded-full bg-emerald-50 px-2 py-1 text-xs text-emerald-700 capitalize">
                                {selected.status}
                            </span>
                        </div>
                        <dl className="mt-4 space-y-2 text-sm">
                            <div className="flex justify-between">
                                <dt className="text-slate-500">Student</dt>
                                <dd>{selected.student}</dd>
                            </div>
                            <div className="flex justify-between">
                                <dt className="text-slate-500">Class</dt>
                                <dd>{selected.class}</dd>
                            </div>
                            <div className="flex justify-between">
                                <dt className="text-slate-500">Fee month</dt>
                                <dd>{selected.fee_month}</dd>
                            </div>
                            <div className="flex justify-between">
                                <dt className="text-slate-500">Method</dt>
                                <dd className="capitalize">
                                    {selected.method}
                                </dd>
                            </div>
                            <div className="flex justify-between">
                                <dt className="text-slate-500">Date</dt>
                                <dd>{selected.paid_at}</dd>
                            </div>
                        </dl>
                        <div className="mt-5">
                            <div className="mb-2 text-sm font-medium">
                                Revenue split
                            </div>
                            <div className="flex h-2 overflow-hidden rounded-full">
                                <div
                                    className="bg-blue-600"
                                    style={{
                                        width: `${selected.teacher_pct}%`,
                                    }}
                                />
                                <div
                                    className="bg-teal-400"
                                    style={{
                                        width: `${100 - selected.teacher_pct}%`,
                                    }}
                                />
                            </div>
                            <div className="mt-2 flex justify-between text-sm">
                                <span>Teacher ({selected.teacher_pct}%)</span>
                                <span>{selected.teacher_share}</span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span>Institute</span>
                                <span>{selected.institute_share}</span>
                            </div>
                            <p className="mt-2 text-xs text-slate-500">
                                Teacher: {selected.teacher_name}
                            </p>
                        </div>
                        {selected.notice && (
                            <div className="mt-5 rounded-xl bg-slate-50 p-4">
                                <div className="text-sm font-medium">
                                    Parent notice
                                </div>
                                <p className="mt-1 text-sm">
                                    {selected.notice.parent_name} ·{' '}
                                    {selected.notice.parent_mobile}
                                </p>
                                <p className="mt-2 text-xs text-slate-600">
                                    {selected.notice.sms_body}
                                </p>
                                <div className="mt-3 flex gap-2">
                                    <a
                                        href={selected.notice.whatsapp_url}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-medium text-white"
                                    >
                                        WhatsApp link
                                    </a>
                                    <a
                                        href={selected.notice.sms_url}
                                        className="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs"
                                    >
                                        SMS
                                    </a>
                                </div>
                            </div>
                        )}
                    </div>
                )}
            </div>
            {open && (
                <div className="fixed inset-0 z-20 flex items-center justify-center bg-slate-900/40 p-4">
                    <form
                        onSubmit={submit}
                        className="w-full max-w-lg rounded-2xl bg-white p-5"
                    >
                        <h2 className="text-lg font-semibold">
                            Record payment
                        </h2>
                        <p className="mb-4 text-sm text-slate-500">
                            After posting, an SMS and WhatsApp link are prepared
                            for the parent mobile saved at registration.
                        </p>
                        <label className="mb-3 block text-sm">
                            Student
                            <select
                                className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                value={form.data.student_id}
                                onChange={(event) =>
                                    chooseStudent(Number(event.target.value))
                                }
                            >
                                {[
                                    ...new Map(
                                        outstanding.map((row) => [
                                            row.student_id,
                                            row.student,
                                        ]),
                                    ).entries(),
                                ].map(([id, name]) => (
                                    <option key={id} value={id}>
                                        {name}
                                    </option>
                                ))}
                            </select>
                        </label>
                        {studentCharges.map((charge) => (
                            <div
                                key={charge.id}
                                className="mb-2 flex justify-between text-sm"
                            >
                                <span>{charge.class}</span>
                                <span>{charge.balance}</span>
                            </div>
                        ))}
                        <label className="mb-4 block text-sm">
                            Method
                            <select
                                className="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2"
                                value={form.data.method}
                                onChange={(e) =>
                                    form.setData('method', e.target.value)
                                }
                            >
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="bank">Bank transfer</option>
                            </select>
                        </label>
                        {form.errors.allocations && (
                            <p className="mb-2 text-xs text-rose-600">
                                {form.errors.allocations}
                            </p>
                        )}
                        <div className="flex justify-end gap-2">
                            <button
                                type="button"
                                className="rounded-lg border px-3 py-2 text-sm"
                                onClick={() => setOpen(false)}
                            >
                                Cancel
                            </button>
                            <button className="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white">
                                Post payment
                            </button>
                        </div>
                    </form>
                </div>
            )}
        </>
    );
}
