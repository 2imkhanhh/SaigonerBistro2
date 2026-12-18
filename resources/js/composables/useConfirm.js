import { reactive } from 'vue';

const confirmState = reactive({
  open: false,
  title: 'Xác nhận',
  message: '',
  confirmLabel: 'Xác nhận',
  cancelLabel: 'Hủy',
  resolver: null,
});

export function useConfirm() {
  const askConfirm = ({
    title = 'Xác nhận thao tác',
    message = 'Bạn có chắc chắn muốn thực hiện thao tác này?',
    confirmLabel = 'Xác nhận',
    cancelLabel = 'Hủy',
  } = {}) => {
    confirmState.title = title;
    confirmState.message = message;
    confirmState.confirmLabel = confirmLabel;
    confirmState.cancelLabel = cancelLabel;
    confirmState.open = true;

    return new Promise((resolve) => {
      confirmState.resolver = resolve;
    });
  };

  const resolveConfirm = (result) => {
    confirmState.open = false;
    if (confirmState.resolver) {
      confirmState.resolver(result);
      confirmState.resolver = null;
    }
  };

  return {
    confirmState,
    askConfirm,
    resolveConfirm,
  };
}

