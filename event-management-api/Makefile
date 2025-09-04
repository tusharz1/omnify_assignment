startDB:
	docker run \
        --name event_mgmt_pg_db \
    -e POSTGRES_PASSWORD=postgres \
    -e POSTGRES_USER=postgres \
    -e POSTGRES_DB=event_management \
        -p 5433:5432 \
        --rm -d  \
    postgres:16.3-alpine3.20