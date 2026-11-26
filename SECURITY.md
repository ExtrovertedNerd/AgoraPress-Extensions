# Security

## Report a vulnerability privately

Do not file a public GitHub issue for an unreleased security flaw.

Use GitHub private vulnerability reporting on this repository
(Security, then Report a vulnerability), or contact Ken through his
usual private channel.

## Signed releases

Official release zips and `catalog.json` are signed with minisign.
The public key is `minisign.pub` in this repository. AgoraPress
clients must verify a signature before installing from the catalog.

Verify a signed file with:

```
minisign -Vm catalog.json -p minisign.pub
```

## Secrets

Do not put passwords, tokens, or private keys in this repository, in
issues, or in chat. Reference file paths only.
