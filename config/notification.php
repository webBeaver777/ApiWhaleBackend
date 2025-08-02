<?php

return [
    'list' => [
        [
            'id' => 1,
            'alias' => [
                'notification-subscribe-followed',
            ],
            'type' => 'Followers',
            'title' => 'Notify when smb followed you',
            'description' => '%s followed for your updates',
            'is_work' => true,
        ],
        [
            'id' => 2,
            'alias' => [
                'notification-subscribe-follower-update-avatar',
                'notification-subscribe-follower-update-nickname',
                'notification-subscribe-follower-update-bio',
                'notification-subscribe-follower-update-social',
            ],
            'type' => 'Followings',
            'title' => 'Change personal data',
            'description' => '%s changed personal data',
            'is_work' => true,
        ],
        [
            'id' => 3,
            'alias' => [
                'notification-subscribe-following-publication',
            ],
            'type' => 'Followings',
            'title' => 'Notify when your following publish new publication',
            'is_work' => false,
            'description' => '%s published new publication',
        ],
        [
            'id' => 4,
            'alias' => [
                'notification-publication-liked',
            ],
            'type' => 'Publications',
            'title' => 'Smb like your post',
            'is_work' => true,
            'description' => '%s liked your post',
        ],
        [
            'id' => 5,
            'alias' => [
                'notification-publication-comment-created',
            ],
            'type' => 'Publications',
            'title' => 'Smb comment your post',
            'is_work' => true,
            'description' => '%s commented your post',
        ],
        [
            'id' => 6,
            'alias' => [
                'notification-comment-news',
            ],
            'type' => 'News&Events',
            'title' => 'Smb answer on your comment in News&Events',
            'is_work' => false,
            'description' => '%s answered on your comment',
        ],
        [
            'id' => 7,
            'alias' => [
                'notification-tactile-started-new-cycle',
            ],
            'type' => 'My Notifications',
            'title' => 'Tactile started new cycle',
            'is_work' => false,
        ],
        [
            'id' => 8,
            'alias' => [
                'notification-tactile-auto-upgraded-to-new-level',
            ],
            'type' => 'My Notifications',
            'title' => 'Tactile Auto upgraded to new level',
            'is_work' => false,
        ],
        [
            'id' => 9,
            'alias' => [
                'notification-purchase-new-tactile-level',
            ],
            'type' => 'My Notifications',
            'title' => 'Purchase new Tactile level',
            'is_work' => false,
        ],
        [
            'id' => 10,
            'alias' => [
                'notification-tier-is-over',
            ],
            'type' => 'My Notifications',
            'title' => 'Tier is over',
            'is_work' => false,
        ],
        [
            'id' => 11,
            'alias' => [
                'notification-purchase-new-royalty-nft',
            ],
            'type' => 'My Notifications',
            'title' => 'Purchase new Royalty NFT',
            'is_work' => false,
        ],
        [
            'id' => 12,
            'alias' => [
                'notification-need-to-withdraw-your-bonuses-reward',
            ],
            'type' => 'My Notifications',
            'title' => 'Need to withdraw your bonuses reward',
            'is_work' => false,
        ],
        [
            'id' => 13,
            'alias' => [
                'notification-support-answer',
            ],
            'type' => 'Support',
            'title' => 'Support Update',
            'is_work' => false,
            'description' => 'Support answered on your question',
        ],
        [
            'id' => 14,
            'alias' => [
                'notification-publication-comment-answer-created',
            ],
            'type' => 'Publication',
            'title' => 'Smb answered to your comment',
            'is_work' => true,
            'description' => '%s answered to your comment',
        ],
    ],
];
