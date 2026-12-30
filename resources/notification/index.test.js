import assert from "node:assert/strict";
import { test } from "node:test";
import { build } from "vite";

// DOM mínimo: só o que o script usa.
class FakeElement {
    children = [];
    classList = { add() {} };
    dataset = {};
    textContent = "";
    #html = "";

    set innerHTML(value) {
        this.#html = value;
        this.children = [];
    }

    get outerHTML() {
        return this.#html + this.children.map((child) => child.outerHTML).join("");
    }

    append(...children) {
        this.children.push(...children);
    }

    appendChild(child) {
        this.children.push(child);
    }

    setAttribute() {}

    addEventListener() {}
}

test("faz uma chamada e escapa título e remetente no painel e no toast", async () => {
    const { output } = await build({
        configFile: false,
        logLevel: "silent",
        define: { "import.meta.env.VITE_API_URL": '"http://api.test"' },
        build: {
            write: false,
            rollupOptions: { input: "resources/notification/index.js" },
        },
    });

    const body = new FakeElement();
    const panel = new FakeElement();
    const count = new FakeElement();
    const requests = [];
    const notification = (id, readed_at) => ({
        id,
        title: "<img src=x onerror=alert(1)>",
        created_by: "<b>Loja & Cia</b>",
        readed_at,
    });

    body.dataset.store = "7";

    globalThis.window = globalThis;
    globalThis.location = { href: "http://intranet.test/" };
    globalThis.document = {
        body,
        cookie: "",
        createElement: () => new FakeElement(),
        createDocumentFragment: () => new FakeElement(),
        querySelector: (selector) =>
            selector === ".notification-count" ? count : panel,
    };
    globalThis.XMLHttpRequest = class {
        upload = {};
        onloadend = null;

        open(method, url) {
            requests.push(`${method} ${url}`);
        }

        setRequestHeader() {}

        getAllResponseHeaders() {
            return "";
        }

        send() {
            this.status = 200;
            this.responseText = JSON.stringify({
                data: [notification(1, "hoje"), notification(2, null)],
            });
            setTimeout(() => this.onloadend());
        }
    };

    await import(
        `data:text/javascript,${encodeURIComponent(output[0].code)}`
    );
    await new Promise((resolve) => setTimeout(resolve, 50));

    assert.deepEqual(requests, [
        "GET http://api.test/api/v1/notifications/recipient/7",
    ]);
    assert.equal(count.textContent, 1);

    for (const [html, total] of [
        [panel.outerHTML, 2],
        [body.outerHTML, 1],
    ]) {
        assert.equal(html.split("&lt;img src=x").length - 1, total);
        assert.equal(html.split("&lt;b&gt;Loja &amp; Cia").length - 1, total);
        assert.doesNotMatch(html, /<img|<b>/);
    }
});
