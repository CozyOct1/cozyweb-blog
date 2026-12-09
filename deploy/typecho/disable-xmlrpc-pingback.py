import sqlite3


DB = "/opt/homelab/data/typecho/site/usr/typecho.db"

connection = sqlite3.connect(DB)
try:
    connection.execute("BEGIN IMMEDIATE")
    connection.execute(
        "UPDATE typecho_options SET value = '0' WHERE name = 'allowXmlRpc'"
    )
    if connection.total_changes != 1:
        raise RuntimeError("allowXmlRpc option was not updated exactly once")
    connection.execute(
        "UPDATE typecho_options SET value = '0' WHERE name = 'defaultAllowPing'"
    )
    if connection.total_changes < 2:
        raise RuntimeError("defaultAllowPing option is missing")
    connection.execute(
        "UPDATE typecho_contents SET allowPing = '0' WHERE allowPing <> '0' OR allowPing IS NULL"
    )
    if connection.execute("PRAGMA integrity_check").fetchone()[0] != "ok":
        raise RuntimeError("SQLite integrity check failed")
    connection.commit()
finally:
    connection.close()

print("allowXmlRpc=0 defaultAllowPing=0 all_contents_allowPing=0 integrity=ok")
