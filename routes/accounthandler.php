<?php
use watrlabs\router\Routing;

global $router; // IMPORTANT: KEEP THIS HERE!

$router->get("/account/two-step-enabled", function () {
    return [
        "isEnabled"=>true,
        "authProviders"=> ["Email", "AuthenticatorApp"],
        "backupCodesRemaining"=> 8
    ];
});

$router->get("/notifications/v1/get-settings", function () {
    return [
        "settings" => [
            [
                "notificationType" => "FriendRequestReceived",
                "destinationTypes" => ["Web", "Push", "Email"],
                "enabled" => true
            ],
            [
                "notificationType" => "PrivateMessageReceived",
                "destinationTypes" => ["Web", "Push"],
                "enabled" => true
            ],
            [
                "notificationType" => "TradeCompleted",
                "destinationTypes" => ["Web"],
                "enabled" => false
            ]
        ],
        "optOutDestinationTypes" => ["Email"]
    ];
});