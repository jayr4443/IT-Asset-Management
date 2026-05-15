// 1️⃣ Mock jQuery BEFORE requiring AjaxManager
global.$ = {
  ajax: jest.fn((options) => ({
    done: (callback) => {
      callback({ status: "ok" }); // simulate success
      return { fail: () => {} }; // chainable
    },
    fail: (callback) => ({ done: () => {} }), // chainable
  })),
};

// 2️⃣ Require AjaxManager using relative path
const AjaxManager = require("./ajaxManager.js"); // ✅ include './' and '.js'

describe("AjaxManager", () => {
  test("post calls $.ajax with correct parameters", () => {
    const ajax = new AjaxManager("/backend/");
    const onSuccess = jest.fn();
    const onError = jest.fn();

    ajax.post("get_notification.php", { key: "value" }, onSuccess, onError);

    expect($.ajax).toHaveBeenCalledWith(
      expect.objectContaining({
        type: "POST",
        url: "/backend/get_notification.php",
        data: { key: "value" },
        dataType: "json",
      }),
    );

    expect(onSuccess).toHaveBeenCalledWith({ status: "ok" });
    expect(onError).not.toHaveBeenCalled();
  });
});
