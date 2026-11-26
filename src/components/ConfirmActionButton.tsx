"use client";

interface ConfirmActionButtonProps {
  action: () => Promise<void>;
  confirmMessage: string;
  label: string;
  className?: string;
}

export function ConfirmActionButton({
  action,
  confirmMessage,
  label,
  className = "btn-danger-row",
}: ConfirmActionButtonProps) {
  return (
    <form
      action={action}
      onSubmit={(e) => {
        if (!window.confirm(confirmMessage)) {
          e.preventDefault();
        }
      }}
      style={{ display: "inline" }}
    >
      <button type="submit" className={className}>
        {label}
      </button>
    </form>
  );
}
