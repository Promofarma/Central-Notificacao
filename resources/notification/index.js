import body from "./utils/body";
import { fetchNotificationByRecipientId } from "./utils/fetchNotificationByRecipientId";

import { initToast } from "./toast";
import { initPanel } from "./panel";

const init = async () => {
    if (!body.storeId) {
        console.log(
            "O atributo [data-store] não está definido no elemento body"
        );
        return;
    }

    const { data } = await fetchNotificationByRecipientId(body.storeId);

    // Falha na API: mantém o painel como está.
    if (!data) return;

    initPanel({ notifications: data });

    initToast({ body, notifications: data });
};

init();
